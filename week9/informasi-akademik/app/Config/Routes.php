<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Route CRUD standar: index, new, create, edit, update, delete.
$crud = static function (RouteCollection $routes, string $uri, string $controller): void {
    $routes->get($uri, "{$controller}::index");
    $routes->get("{$uri}/new", "{$controller}::new");
    $routes->post($uri, "{$controller}::create");
    $routes->get("{$uri}/(:num)/edit", "{$controller}::edit/$1");
    $routes->post("{$uri}/(:num)", "{$controller}::update/$1");
    $routes->post("{$uri}/(:num)/delete", "{$controller}::delete/$1");
};

// Login / logout
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Semua role yang sudah login
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('profil', 'Profil::index');
    $routes->post('profil/password', 'Profil::password');
});

// Admin: master data
$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes) use ($crud): void {
    $crud($routes, 'mahasiswa', 'Admin\Mahasiswa');
    $crud($routes, 'dosen', 'Admin\Dosen');
    $crud($routes, 'matakuliah', 'Admin\MataKuliah');
    $crud($routes, 'kelas', 'Admin\Kelas');
    $routes->get('kelas/(:num)', 'Admin\Kelas::show/$1');
});

// Dosen: kelas yang diampu dan input nilai
$routes->group('dosen', ['filter' => 'auth:dosen'], static function (RouteCollection $routes): void {
    $routes->get('kelas', 'Dosen\Kelas::index');
    $routes->get('kelas/(:num)', 'Dosen\Kelas::show/$1');
    $routes->post('kelas/(:num)/nilai', 'Dosen\Kelas::simpanNilai/$1');
});

// Mahasiswa: KRS dan KHS
$routes->group('mahasiswa', ['filter' => 'auth:mahasiswa'], static function (RouteCollection $routes): void {
    $routes->get('krs', 'Mahasiswa\Krs::index');
    $routes->post('krs', 'Mahasiswa\Krs::ambil');
    $routes->post('krs/(:num)/batal', 'Mahasiswa\Krs::batal/$1');
    $routes->get('khs', 'Mahasiswa\Khs::index');
});
