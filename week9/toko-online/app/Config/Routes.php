<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------
// Toko (publik)
// ---------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('produk/(:segment)', 'Home::show/$1');

$routes->get('keranjang', 'Cart::index');
$routes->post('keranjang', 'Cart::add');
$routes->post('keranjang/update', 'Cart::update');
$routes->post('keranjang/(:num)/hapus', 'Cart::remove/$1');

// Akun pelanggan
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Hanya pelanggan yang sudah login
$routes->group('', ['filter' => 'auth:customer'], static function (RouteCollection $routes): void {
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::place');

    $routes->get('pesanan', 'Orders::index');
    $routes->get('pesanan/(:segment)', 'Orders::show/$1');
    $routes->post('pesanan/(:segment)/batal', 'Orders::cancel/$1');
    $routes->post('pesanan/(:segment)/diterima', 'Orders::received/$1');
});

// ---------------------------------------------------------------
// Admin
// ---------------------------------------------------------------
$crud = static function (RouteCollection $routes, string $uri, string $controller): void {
    $routes->get($uri, "{$controller}::index");
    $routes->get("{$uri}/new", "{$controller}::new");
    $routes->post($uri, "{$controller}::create");
    $routes->get("{$uri}/(:num)/edit", "{$controller}::edit/$1");
    $routes->post("{$uri}/(:num)", "{$controller}::update/$1");
    $routes->post("{$uri}/(:num)/delete", "{$controller}::delete/$1");
};

$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes) use ($crud): void {
    $routes->get('/', 'Admin\Dashboard::index');
    $crud($routes, 'kategori', 'Admin\Categories');
    $crud($routes, 'produk', 'Admin\Products');

    $routes->get('pesanan', 'Admin\Orders::index');
    $routes->get('pesanan/(:num)', 'Admin\Orders::show/$1');
    $routes->post('pesanan/(:num)/status', 'Admin\Orders::updateStatus/$1');
});
