<?php

namespace App\Controllers;

class User extends BaseController
{
    public function dashboard()
    {
        // Jika yang masuk bukan user (misal admin nyasar), lempar ke tempat yang benar
        if (session()->get('role') !== 'user') {
            return redirect()->to('/login')->with('error', 'Akses ditolak.');
        }

        return view('user/dashboard');
    }
}