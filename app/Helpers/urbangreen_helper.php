<?php

if (! function_exists('ug_user')) {
    function ug_user(): ?array
    {
        $session = session();
        if (! $session->get('user_id')) {
            return null;
        }

        return [
            'id'       => (int) $session->get('user_id'),
            'name'     => (string) $session->get('user_name'),
            'email'    => (string) $session->get('user_email'),
            'role'     => (string) $session->get('user_role'),
            'unit_tim' => (string) $session->get('user_unit'),
        ];
    }
}

if (! function_exists('ug_role_label')) {
    function ug_role_label(string $role): string
    {
        return match ($role) {
            'admin'      => 'Admin / Pengelola',
            'petugas'    => 'Petugas Lapangan',
            'komunitas'  => 'Komunitas Lingkungan',
            'masyarakat' => 'Masyarakat',
            default      => ucfirst($role),
        };
    }
}

if (! function_exists('ug_home_route')) {
    function ug_home_route(string $role): string
    {
        return match ($role) {
            'admin'   => '/admin/dashboard',
            'petugas' => '/petugas/tugas',
            default   => '/dashboard',
        };
    }
}

if (! function_exists('ug_status_badge')) {
    function ug_status_badge(string $status): string
    {
        return match ($status) {
            'Selesai'                    => 'bg-success-container text-on-success-container',
            'Terverifikasi'              => 'bg-light-primary-container text-dark-green',
            'Ditugaskan'                 => 'bg-info-container text-on-info-container',
            'Dalam Penanganan'           => 'bg-info-container text-on-info-container',
            'Menunggu Pemeriksaan Hasil' => 'bg-warning-container text-on-warning-container',
            'Dalam Verifikasi'           => 'bg-info-container text-on-info-container',
            'Menunggu Verifikasi'        => 'bg-warning-container text-on-warning-container',
            'Ditolak'                    => 'bg-danger-container text-on-danger-container',
            default                      => 'bg-light-surface-container text-light-on-surface-variant',
        };
    }
}

if (! function_exists('ug_priority_badge')) {
    function ug_priority_badge(?string $priority): string
    {
        return match ($priority) {
            'Tinggi' => 'bg-danger-container text-on-danger-container',
            'Sedang' => 'bg-warning-container text-on-warning-container',
            'Rendah' => 'bg-light-primary-container text-dark-green',
            default  => 'bg-light-surface-container text-light-on-surface-variant',
        };
    }
}

if (! function_exists('ug_condition_badge')) {
    function ug_condition_badge(string $kondisi): string
    {
        return match ($kondisi) {
            'Baik'   => 'bg-success-container text-on-success-container',
            'Sedang' => 'bg-warning-container text-on-warning-container',
            'Buruk'  => 'bg-danger-container text-on-danger-container',
            default  => 'bg-light-surface-container text-light-on-surface-variant',
        };
    }
}

if (! function_exists('ug_format_dt')) {
    function ug_format_dt(?string $dt): string
    {
        if (! $dt) {
            return '-';
        }
        $ts = strtotime($dt);
        if ($ts === false) {
            return $dt;
        }
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $m = $months[(int) date('n', $ts)] ?? date('M', $ts);

        return date('d', $ts) . ' ' . $m . ' ' . date('Y, H:i', $ts) . ' WIB';
    }
}

if (! function_exists('ug_format_date')) {
    function ug_format_date(?string $dt): string
    {
        if (! $dt) {
            return '-';
        }
        $ts = strtotime($dt);
        if ($ts === false) {
            return $dt;
        }
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $m = $months[(int) date('n', $ts)] ?? date('M', $ts);

        return date('d', $ts) . ' ' . $m . ' ' . date('Y', $ts);
    }
}

