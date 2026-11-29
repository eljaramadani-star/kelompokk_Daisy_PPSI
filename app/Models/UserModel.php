<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password_hash',
        'role',
        'unit_tim',
        'phone',
        'status_akun',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    public function getOfficersWithActiveTaskCount(?string $search = null): array
    {
        $builder = $this->db->table('users u')
            ->select("u.*, COUNT(DISTINCT CASE WHEN r.status IN ('Ditugaskan','Dalam Penanganan','Menunggu Pemeriksaan Hasil') AND ra.is_active = 1 THEN r.id END) AS active_tasks", false)
            ->join('report_assignments ra', 'ra.officer_id = u.id AND ra.is_active = 1', 'left')
            ->join('reports r', 'r.id = ra.report_id', 'left')
            ->where('u.role', 'petugas')
            ->groupBy('u.id')
            ->orderBy('u.name', 'ASC');

        if ($search !== null && trim($search) !== '') {
            $q = trim($search);
            $builder->groupStart()
                ->like('u.name', $q)
                ->orLike('u.email', $q)
                ->orLike('u.unit_tim', $q)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }
}

