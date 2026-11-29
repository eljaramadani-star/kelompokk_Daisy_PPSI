<?php

namespace App\Models;

use CodeIgniter\Model;

class RthModel extends Model
{
    protected $table            = 'rth';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'nama',
        'slug',
        'alamat',
        'kecamatan',
        'kelurahan',
        'deskripsi',
        'latitude',
        'longitude',
        'luas_m2',
        'kondisi',
        'status_data',
        'is_demo',
        'cover_photo',
    ];

    public function getPublicList(array $filters = []): array
    {
        $builder = $this->db->table('rth r')
            ->select('r.*, rc.nama_kategori, COUNT(DISTINCT rf.facility_id) AS facility_count', false)
            ->join('rth_categories rc', 'rc.id = r.category_id', 'left')
            ->join('rth_facilities rf', 'rf.rth_id = r.id', 'left')
            ->where('r.status_data !=', 'nonaktif')
            ->groupBy('r.id')
            ->orderBy('r.nama', 'ASC');

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('r.nama', $q)
                ->orLike('r.kecamatan', $q)
                ->orLike('r.alamat', $q)
                ->groupEnd();
        }
        if (! empty($filters['kecamatan']) && $filters['kecamatan'] !== 'all') {
            $builder->where('r.kecamatan', $filters['kecamatan']);
        }
        if (! empty($filters['kondisi']) && $filters['kondisi'] !== 'all') {
            $builder->where('r.kondisi', $filters['kondisi']);
        }

        return $builder->get()->getResultArray();
    }

    public function getAdminList(array $filters = []): array
    {
        $builder = $this->db->table('rth r')
            ->select('r.*, rc.nama_kategori, COUNT(DISTINCT rf.facility_id) AS facility_count', false)
            ->join('rth_categories rc', 'rc.id = r.category_id', 'left')
            ->join('rth_facilities rf', 'rf.rth_id = r.id', 'left')
            ->groupBy('r.id')
            ->orderBy('r.updated_at', 'DESC')
            ->orderBy('r.id', 'DESC');

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('r.nama', $q)
                ->orLike('r.kecamatan', $q)
                ->orLike('r.alamat', $q)
                ->groupEnd();
        }
        if (! empty($filters['kecamatan']) && $filters['kecamatan'] !== 'all') {
            $builder->where('r.kecamatan', $filters['kecamatan']);
        }
        if (! empty($filters['kondisi']) && $filters['kondisi'] !== 'all') {
            $builder->where('r.kondisi', $filters['kondisi']);
        }

        return $builder->get()->getResultArray();
    }

    public function getDetailWithRelations(int|string $idOrSlug): ?array
    {
        $builder = $this->db->table('rth r')
            ->select('r.*, rc.nama_kategori')
            ->join('rth_categories rc', 'rc.id = r.category_id', 'left');

        if (is_numeric($idOrSlug)) {
            $builder->where('r.id', (int) $idOrSlug);
        } else {
            $builder->where('r.slug', (string) $idOrSlug);
        }

        $rth = $builder->get()->getRowArray();
        if (! $rth) {
            return null;
        }

        $rth['facilities'] = $this->db->table('facilities f')
            ->select('f.*')
            ->join('rth_facilities rf', 'rf.facility_id = f.id')
            ->where('rf.rth_id', $rth['id'])
            ->orderBy('f.nama_fasilitas', 'ASC')
            ->get()
            ->getResultArray();

        $rth['photos'] = $this->db->table('rth_photos')
            ->where('rth_id', $rth['id'])
            ->orderBy('is_cover', 'DESC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $rth;
    }

    public function syncFacilities(int $rthId, array $facilityIds): void
    {
        $this->db->table('rth_facilities')->where('rth_id', $rthId)->delete();
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $facilityIds))));
        foreach ($cleanIds as $fid) {
            $this->db->table('rth_facilities')->insert([
                'rth_id'      => $rthId,
                'facility_id' => $fid,
            ]);
        }
    }

    public function getKecamatanOptions(): array
    {
        $rows = $this->db->table('rth')
            ->select('kecamatan')
            ->distinct()
            ->where('status_data !=', 'nonaktif')
            ->orderBy('kecamatan', 'ASC')
            ->get()
            ->getResultArray();

        return array_column($rows, 'kecamatan');
    }

    public static function hasValidCoordinates(?array $rth): bool
    {
        if (! $rth || $rth['latitude'] === null || $rth['longitude'] === null) {
            return false;
        }
        $lat = (float) $rth['latitude'];
        $lng = (float) $rth['longitude'];

        return $lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0 && ($lat !== 0.0 || $lng !== 0.0);
    }
}

