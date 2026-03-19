<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🏠 LANDING / DEFAULT
$routes->get('/', 'Auth::login');

// 🔐 AUTHENTICATION
$routes->group('', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login/process', 'Auth::processLogin');
    $routes->get('logout', 'Auth::logout');
});

// 📝 REGISTER
$routes->group('register', function($routes) {
    $routes->get('/', 'Auth::register');
    $routes->post('process', 'Auth::processRegister');
});

// 👤 USER (Tambahkan filter 'auth' jika sudah membuat Shield/Filter sendiri)
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'User::dashboard');
    // Tambahkan rute user lainnya di sini, misal:
    // $routes->get('profil', 'User::profil');
});

// 👨‍💻 ADMIN (Tambahkan filter 'auth' atau 'admin' untuk keamanan)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
});