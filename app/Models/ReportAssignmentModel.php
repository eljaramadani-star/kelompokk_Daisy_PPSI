<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportAssignmentModel extends Model
{
    protected $table            = 'report_assignments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'report_id',
        'officer_id',
        'assigned_by',
        'assigned_at',
        'due_date',
        'catatan_penugasan',
        'is_active',
    ];

    public function getActiveAssignments(): array
    {
        return $this->db->table('report_assignments ra')
            ->select('ra.*, r.nomor_laporan, r.kategori, r.prioritas, r.status, r.lokasi_umum, rth.nama AS rth_nama, u.name AS officer_name, u.unit_tim AS officer_unit', false)
            ->join('reports r', 'r.id = ra.report_id')
            ->join('rth', 'rth.id = r.rth_id', 'left')
            ->join('users u', 'u.id = ra.officer_id')
            ->where('ra.is_active', 1)
            ->whereIn('r.status', ['Ditugaskan', 'Dalam Penanganan', 'Menunggu Pemeriksaan Hasil'])
            ->orderBy('ra.assigned_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}

