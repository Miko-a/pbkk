<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------
// Frontend publik
// ---------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('produk', 'ProductController::index');
$routes->get('produk/(:segment)', 'ProductController::show/$1');

// Autentikasi
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->post('logout', 'AuthController::logout');

// ---------------------------------------------------------------
// Customer (wajib login sebagai customer)
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'auth:customer'], static function (RouteCollection $routes): void {
    $routes->get('keranjang', 'CartController::index');
    $routes->post('keranjang/tambah', 'CartController::add');
    $routes->post('keranjang/(:num)/ubah', 'CartController::update/$1');
    $routes->post('keranjang/(:num)/hapus', 'CartController::remove/$1');

    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::place');

    $routes->get('pesanan', 'OrderController::index');
    $routes->get('pesanan/(:segment)', 'OrderController::show/$1');
    $routes->post('pesanan/(:segment)/bayar', 'OrderController::pay/$1');
    $routes->post('pesanan/(:segment)/batal', 'OrderController::cancel/$1');
    $routes->post('pesanan/(:segment)/diterima', 'OrderController::received/$1');

    $routes->get('akun/alamat', 'AddressController::index');
    $routes->get('akun/alamat/baru', 'AddressController::new');
    $routes->post('akun/alamat', 'AddressController::create');
    $routes->get('akun/alamat/(:num)/edit', 'AddressController::edit/$1');
    $routes->post('akun/alamat/(:num)', 'AddressController::update/$1');
    $routes->post('akun/alamat/(:num)/hapus', 'AddressController::delete/$1');
    $routes->post('akun/alamat/(:num)/utama', 'AddressController::makeDefault/$1');
});

// Bukti pembayaran disimpan di luar folder public; hanya pemilik pesanan, admin, dan operator yang bisa melihat.
$routes->get('bukti-bayar/(:num)', 'OrderController::proof/$1', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Panel admin & operator
// ---------------------------------------------------------------
$routes->group('admin', ['filter' => 'auth:admin,operator', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('/', 'DashboardController::index');

    $routes->get('pesanan', 'OrderController::index');
    $routes->get('pesanan/(:num)', 'OrderController::show/$1');

    $routes->get('pengiriman', 'ShipmentController::index');
    $routes->post('pengiriman/(:num)', 'ShipmentController::update/$1');

    $routes->get('stok', 'StockController::index');
    $routes->post('stok/(:num)', 'StockController::update/$1');
});

// Khusus administrator
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $crud = static function (string $uri, string $controller) use ($routes): void {
        $routes->get($uri, "{$controller}::index");
        $routes->get("{$uri}/baru", "{$controller}::new");
        $routes->post($uri, "{$controller}::create");
        $routes->get("{$uri}/(:num)/edit", "{$controller}::edit/$1");
        $routes->post("{$uri}/(:num)", "{$controller}::update/$1");
        $routes->post("{$uri}/(:num)/hapus", "{$controller}::delete/$1");
    };
    $crud('kategori', 'CategoryController');
    $crud('produk', 'ProductController');

    $routes->get('pelanggan', 'CustomerController::index');
    $routes->get('pelanggan/(:num)', 'CustomerController::show/$1');
    $routes->post('pelanggan/(:num)/status', 'CustomerController::toggle/$1');

    $routes->post('pesanan/(:num)/batal', 'OrderController::cancel/$1');

    $routes->get('pembayaran', 'PaymentController::index');
    $routes->post('pembayaran/(:num)/verifikasi', 'PaymentController::verify/$1');

    $routes->get('laporan', 'ReportController::index');
});
