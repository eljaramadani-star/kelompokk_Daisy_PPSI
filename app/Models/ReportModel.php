<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    public const STATUSES = [
        'Menunggu Verifikasi',
        'Dalam Verifikasi',
        'Ditolak',
        'Terverifikasi',
        'Ditugaskan',
        'Dalam Penanganan',
        'Menunggu Pemeriksaan Hasil',
        'Selesai',
    ];

    public const CATEGORIES = [
        'Fasilitas rusak',
        'Sampah atau kebersihan',
        'Tanaman rusak atau kurang terawat',
        'Penerangan atau keamanan',
        'Drainase atau genangan',
        'Kerusakan area/jalur taman',
        'Lainnya',
    ];

    public const PRIORITIES = ['Rendah', 'Sedang', 'Tinggi'];

    protected $table            = 'reports';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nomor_laporan',
        'user_id',
        'rth_id',
        'lokasi_umum',
        'kategori',
        'deskripsi',
        'latitude',
        'longitude',
        'prioritas',
        'status',
        'alasan_penolakan',
        'catatan_penyelesaian',
        'verified_by',
        'verified_at',
        'completed_at',
    ];

    public function generateTicketNumber(): string
    {
        $year   = date('Y');
        $prefix = 'UGR-' . $year . '-';

        $row = $this->db->table('reports')
            ->select('nomor_laporan')
            ->like('nomor_laporan', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $nextSeq = 1;
        if ($row && preg_match('/UGR-\d{4}-(\d+)/', $row['nomor_laporan'], $m)) {
            $nextSeq = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    public function getFilteredList(array $filters = [], ?int $userId = null, ?int $officerId = null): array
    {
        $builder = $this->db->table('reports r')
            ->select('r.*, rth.nama AS rth_nama, rth.kecamatan AS rth_kecamatan, u.name AS pelapor_name, u.email AS pelapor_email, u.role AS pelapor_role, off.id AS officer_id, off.name AS officer_name, off.unit_tim AS officer_unit, ra.assigned_at, ra.due_date, ra.catatan_penugasan', false)
            ->join('rth', 'rth.id = r.rth_id', 'left')
            ->join('users u', 'u.id = r.user_id', 'left')
            ->join('report_assignments ra', 'ra.report_id = r.id AND ra.is_active = 1', 'left')
            ->join('users off', 'off.id = ra.officer_id', 'left')
            ->orderBy('r.created_at', 'DESC')
            ->orderBy('r.id', 'DESC');

        if ($userId !== null) {
            $builder->where('r.user_id', $userId);
        }
        if ($officerId !== null) {
            $builder->where('ra.officer_id', $officerId);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('r.nomor_laporan', $q)
                ->orLike('r.kategori', $q)
                ->orLike('r.deskripsi', $q)
                ->orLike('r.lokasi_umum', $q)
                ->orLike('rth.nama', $q)
                ->groupEnd();
        }
        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $builder->where('r.status', $filters['status']);
        }
        if (! empty($filters['statuses']) && is_array($filters['statuses'])) {
            $builder->whereIn('r.status', $filters['statuses']);
        }
        if (! empty($filters['kategori']) && $filters['kategori'] !== 'all') {
            $builder->where('r.kategori', $filters['kategori']);
        }
        if (! empty($filters['prioritas']) && $filters['prioritas'] !== 'all') {
            if ($filters['prioritas'] === 'none') {
                $builder->where('r.prioritas IS NULL', null, false);
            } else {
                $builder->where('r.prioritas', $filters['prioritas']);
            }
        }
        if (! empty($filters['limit'])) {
            $builder->limit((int) $filters['limit'], (int) ($filters['offset'] ?? 0));
        }

        return $builder->get()->getResultArray();
    }

    public function getDetailFull(int $reportId): ?array
    {
        $report = $this->db->table('reports r')
            ->select('r.*, rth.nama AS rth_nama, rth.alamat AS rth_alamat, rth.kecamatan AS rth_kecamatan, rth.slug AS rth_slug, u.name AS pelapor_name, u.email AS pelapor_email, u.role AS pelapor_role, ver.name AS verifier_name, off.id AS officer_id, off.name AS officer_name, off.unit_tim AS officer_unit, ra.assigned_at, ra.due_date, ra.catatan_penugasan', false)
            ->join('rth', 'rth.id = r.rth_id', 'left')
            ->join('users u', 'u.id = r.user_id', 'left')
            ->join('users ver', 'ver.id = r.verified_by', 'left')
            ->join('report_assignments ra', 'ra.report_id = r.id AND ra.is_active = 1', 'left')
            ->join('users off', 'off.id = ra.officer_id', 'left')
            ->where('r.id', $reportId)
            ->get()
            ->getRowArray();

        if (! $report) {
            return null;
        }

        $report['attachments'] = $this->db->table('report_attachments')
            ->where('report_id', $reportId)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $report['work_updates'] = $this->db->table('work_updates wu')
            ->select('wu.*, u.name AS officer_name, ra.file_path AS photo_path')
            ->join('users u', 'u.id = wu.officer_id', 'left')
            ->join('report_attachments ra', 'ra.id = wu.attachment_id', 'left')
            ->where('wu.report_id', $reportId)
            ->orderBy('wu.created_at', 'ASC')
            ->get()
            ->getResultArray();

        $report['history'] = $this->db->table('report_status_history h')
            ->select('h.*, u.name AS actor_name, u.role AS actor_role')
            ->join('users u', 'u.id = h.changed_by', 'left')
            ->where('h.report_id', $reportId)
            ->orderBy('h.changed_at', 'ASC')
            ->orderBy('h.id', 'ASC')
            ->get()
            ->getResultArray();

        return $report;
    }

    public function getStatusSummary(?int $userId = null): array
    {
        $builder = $this->db->table('reports')
            ->select('status, COUNT(*) AS total', false)
            ->groupBy('status');

        if ($userId !== null) {
            $builder->where('user_id', $userId);
        }

        $rows   = $builder->get()->getResultArray();
        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    public function getPrioritySummary(): array
    {
        $rows = $this->db->table('reports')
            ->select("COALESCE(prioritas, 'Belum Ditetapkan') AS label, COUNT(*) AS total", false)
            ->groupBy('prioritas')
            ->get()
            ->getResultArray();

        $result = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0, 'Belum Ditetapkan' => 0];
        foreach ($rows as $row) {
            $result[$row['label']] = (int) $row['total'];
        }

        return $result;
    }
}

