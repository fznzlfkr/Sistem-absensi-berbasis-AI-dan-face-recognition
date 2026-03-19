<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

public function processLogin()
{
    $session = session();

    $userModel = new \App\Models\UserModel();
    $adminModel = new \App\Models\AdminModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    // ======================
    // 🔥 CEK ADMIN DULU
    // ======================
    $admin = $adminModel->where('email', $email)->first();

    if ($admin) {
        if (password_verify($password, $admin['password'])) {

            $session->set([
                'id_admin'   => $admin['id_admin'],
                'nama'       => $admin['nama'],
                'role'       => 'admin',
                'isLoggedIn' => true
            ]);

            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->back()->with('error', 'Password salah');
        }
    }

    // ======================
    // 🔥 CEK USER
    // ======================
    $user = $userModel->where('email', $email)->first();

    if ($user) {
        if (password_verify($password, $user['password'])) {

            $session->set([
                'id_user'    => $user['id_user'],
                'nama'       => $user['nama'],
                'role'       => 'user',
                'isLoggedIn' => true
            ]);

            return redirect()->to('/user/dashboard');
        } else {
            return redirect()->back()->with('error', 'Password salah');
        }
    }

    // ======================
    // ❌ TIDAK DITEMUKAN
    // ======================
    return redirect()->back()->with('error', 'Email tidak ditemukan');
}
    public function register()
{
    return view('register');
}

public function processRegister()
{
    $model = new \App\Models\UserModel();

    $nama = $this->request->getPost('nama');
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');
    $confirm = $this->request->getPost('confirm_password');

    // 🔥 VALIDASI PASSWORD
    if ($password !== $confirm) {
        return redirect()->back()->with('error', 'Konfirmasi password tidak cocok');
    }

    // 🔥 SIMPAN DATA
    $model->save([
        'nama' => $nama,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ]);

    return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login');
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}