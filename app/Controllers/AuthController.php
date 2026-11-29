<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if ($this->session->get('user_id')) {
            return redirect()->to(ug_home_route((string) $this->session->get('user_role')));
        }

        return view('auth/login', [
            'title' => 'UrbanGreen — Masuk',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];
        $messages = [
            'email' => [
                'required'    => 'Alamat email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 4 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali.');
        }

        if ($user['status_akun'] !== 'aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda saat ini dinonaktifkan oleh pengelola. Hubungi administrator.');
        }

        $this->session->regenerate();
        $this->session->set([
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'user_unit'  => $user['unit_tim'] ?? '',
        ]);

        $redirectTo = $this->session->get('redirect_after_login');
        $this->session->remove('redirect_after_login');

        if (is_string($redirectTo) && $redirectTo !== '' && str_starts_with($redirectTo, base_url())) {
            return redirect()->to($redirectTo)->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        return redirect()->to(ug_home_route($user['role']))->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function registerForm()
    {
        if ($this->session->get('user_id')) {
            return redirect()->to(ug_home_route((string) $this->session->get('user_role')));
        }

        return view('auth/register', [
            'title' => 'UrbanGreen — Buat Akun UrbanGreen',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[160]|is_unique[users.email]',
            'password'         => 'required|min_length[8]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[masyarakat,komunitas]',
            'terms'            => 'required',
        ];
        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Alamat email wajib diisi.',
                'valid_email' => 'Format alamat email tidak valid.',
                'is_unique'   => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 8 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi kata sandi wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi tidak cocok.',
            ],
            'role' => [
                'required' => 'Pilih jenis akun.',
                'in_list'  => 'Jenis akun yang dipilih tidak valid.',
            ],
            'terms' => [
                'required' => 'Anda wajib menyetujui ketentuan penggunaan platform.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => (string) $this->request->getPost('role'),
            'unit_tim'      => trim((string) $this->request->getPost('unit_tim')) ?: null,
            'status_akun'   => 'aktif',
        ]);

        if (! $userId) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat akun. Silakan coba lagi.');
        }

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan masuk menggunakan email dan kata sandi Anda.');
    }

    public function logout()
    {
        $this->session->remove(['user_id', 'user_name', 'user_email', 'user_role', 'user_unit', 'redirect_after_login']);
        $this->session->destroy();

        $cookieConfig = config(\Config\Session::class);
        $response     = redirect()->to('/login')->with('success', 'Anda telah berhasil keluar dari sesi.');
        $response->deleteCookie($cookieConfig->cookieName);

        return $response;
    }
}

