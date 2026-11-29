<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = $session->get('user_id');

        if (! $userId) {
            $session->set('redirect_after_login', current_url());

            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = (new UserModel())->find((int) $userId);
        if (! $user || $user['status_akun'] !== 'aktif') {
            $session->destroy();

            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif atau tidak ditemukan.');
        }

        // Keep session role/name synced with DB
        $session->set([
            'user_id'   => (int) $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

