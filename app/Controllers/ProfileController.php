<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $userId    = (int) $this->session->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        return view('shared/profil', [
            'title'     => 'UrbanGreen — Profil Saya',
            'activeNav' => 'profil',
            'userData'  => $user,
        ]);
    }

    public function update()
    {
        $userId = (int) $this->session->get('user_id');
        $rules  = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'phone'    => 'permit_empty|max_length[30]',
            'unit_tim' => 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $name      = trim((string) $this->request->getPost('name'));
        $phone     = trim((string) $this->request->getPost('phone')) ?: null;
        $unitTim   = trim((string) $this->request->getPost('unit_tim')) ?: null;

        $userModel->update($userId, [
            'name'     => $name,
            'phone'    => $phone,
            'unit_tim' => $unitTim,
        ]);

        $this->session->set([
            'user_name' => $name,
            'user_unit' => $unitTim ?? '',
        ]);

        return redirect()->to('/profil')->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId    = (int) $this->session->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[100]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $current = (string) $this->request->getPost('current_password');
        if (! $user || ! password_verify($current, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $userModel->update($userId, [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/profil')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}

