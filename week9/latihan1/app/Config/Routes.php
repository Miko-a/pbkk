<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// PBKK 2-1: halaman welcome berisi biodata
$routes->get('/', 'Home::index');

// PBKK 2-2: router dan controller baru (about & contact)
$routes->get('about', 'Page::about');
$routes->get('contact', 'Page::contact');

// PBKK 2-7: login / logout
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// PBKK 2-3 s.d. 2-7: halaman admin (template SB Admin 2), hanya untuk user yang sudah login
$routes->group('admin', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin\Dashboard::index');

    // PBKK 2-5 & 2-6: CRUD produk + upload gambar
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/new', 'Admin\Products::new');
    $routes->post('products', 'Admin\Products::create');
    $routes->get('products/(:num)/edit', 'Admin\Products::edit/$1');
    $routes->post('products/(:num)', 'Admin\Products::update/$1');

    // Hanya role "admin" yang boleh menghapus
    $routes->post('products/(:num)/delete', 'Admin\Products::delete/$1', ['filter' => 'role:admin']);
});
