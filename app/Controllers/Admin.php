<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Admin extends BaseController
{
    public function dashboard()
{
    if (session()->get('role') != 'admin') {
        return redirect()->to('/login');
    }

    return view('admin/dashboard');
}
}
