<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'report_status_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'report_id',
        'changed_by',
        'aksi',
        'status_sebelum',
        'status_sesudah',
        'catatan',
        'metadata_json',
        'changed_at',
    ];

    public function getFilteredLogs(array $filters = []): array
    {
        $builder = $this->db->table('report_status_history h')
            ->select('h.*, u.name AS actor_name, u.role AS actor_role, r.nomor_laporan', false)
            ->join('users u', 'u.id = h.changed_by', 'left')
            ->join('reports r', 'r.id = h.report_id', 'left')
            ->orderBy('h.changed_at', 'DESC')
            ->orderBy('h.id', 'DESC');

        if (! empty($filters['aksi']) && $filters['aksi'] !== 'all') {
            $builder->where('h.aksi', $filters['aksi']);
        }
        if (! empty($filters['role']) && $filters['role'] !== 'all') {
            $builder->where('u.role', $filters['role']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('u.name', $q)
                ->orLike('r.nomor_laporan', $q)
                ->orLike('h.catatan', $q)
                ->orLike('h.aksi', $q)
                ->groupEnd();
        }
        if (! empty($filters['date_from'])) {
            $builder->where('h.changed_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if (! empty($filters['date_to'])) {
            $builder->where('h.changed_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (! empty($filters['limit'])) {
            $builder->limit((int) $filters['limit']);
        }

        return $builder->get()->getResultArray();
    }
}

