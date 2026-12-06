<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Rute mengikuti PRD TIKETIN bagian 10. Alias filter: lihat Config/Filters.php
 *   auth            -> harus login
 *   role:a,b        -> harus login dan role termasuk salah satu a/b
 */

// ---------------------------------------------------------------- Public
$routes->get('/', 'Home::index');
$routes->get('events', 'EventController::catalog');
$routes->get('events/(:segment)', 'EventController::detail/$1');

// ---------------------------------------------------------- Authentication
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('auth/forgot', 'AuthController::processForgot');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('auth/reset', 'AuthController::processReset');

// ---------------------------------------------------------- Profil (semua role)
$routes->group('profile', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'ProfileController::index');
    $routes->post('/', 'ProfileController::update');
    $routes->post('password', 'ProfileController::password');
});

// --------------------------------------------------------------- Customer
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::customer');

    $routes->post('checkout', 'BookingController::checkout');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');

    $routes->post('payments', 'PaymentController::store');
    $routes->get('payments/(:segment)', 'PaymentController::pay/$1');
    $routes->get('payments/(:segment)/status', 'PaymentController::status/$1');
    $routes->post('payments/(:segment)/simulate', 'PaymentController::simulate/$1');
    $routes->get('payments/(:segment)/receipt', 'PaymentController::receipt/$1');

    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
    $routes->post('tickets/(:segment)/email', 'ETicketController::email/$1');
});

// -------------------------------------------------- Admin & Organizer
// Organizer hanya boleh mengelola acara miliknya: dicek di controller (kepemilikan data).
$routes->group('admin', ['filter' => 'role:admin,organizer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // Penugasan petugas (harus sebelum resource agar tidak tertangkap "(.*)")
    $routes->post('events/(:num)/officers', 'EventController::assignOfficer/$1');
    $routes->post('events/(:num)/officers/(:num)/remove', 'EventController::removeOfficer/$1/$2');
    // websafe: form HTML (POST) untuk update/delete, selain PUT/DELETE.
    $routes->resource('events', ['controller' => 'EventController', 'websafe' => 1]);
    $routes->resource('tickets', ['controller' => 'TicketController', 'websafe' => 1]);

    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('bookings/(:segment)', 'BookingController::adminShow/$1');
    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');
    $routes->post('payments/(:num)/reject', 'PaymentController::reject/$1');
    $routes->get('etickets', 'ETicketController::adminIndex');

    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/(:segment)', 'ReportController::export/$1');
});

// Khusus admin
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::create');
    $routes->post('categories/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');
    $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');
    $routes->resource('users', ['controller' => 'UserController', 'websafe' => 1]);
});

// ---------------------------------------------------------------- Officer
$routes->group('officer', ['filter' => 'role:admin,organizer,officer'], static function ($routes) {
    $routes->get('scan', 'ValidationController::index');
    $routes->post('validate', 'ValidationController::validateTicket');
    $routes->get('checkins', 'ValidationController::history');
});

// ----------------------------------------------------------------- Webhook
// Tanpa sesi & tanpa CSRF (dikecualikan di Config/Filters.php).
// Signature dan data transaksi diverifikasi di PaymentService::handleCallback().
$routes->post('webhooks/payment', 'PaymentController::webhook');
