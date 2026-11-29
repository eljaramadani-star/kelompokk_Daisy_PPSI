<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->get('/', 'PublicController::beranda');
$routes->get('peta-rth', 'PublicController::peta');
$routes->get('api/rth', 'PublicController::apiRth');
$routes->get('rth/(:segment)', 'PublicController::detail/$1');

// Authentication routes
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::attemptRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('logout', 'AuthController::logout');

// Authenticated shared profile routes
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('profil', 'ProfileController::index');
    $routes->post('profil', 'ProfileController::update');
    $routes->post('profil/password', 'ProfileController::updatePassword');
});

// Citizen / Community routes (also accessible to logged-in users for reporting & tracking own reports)
$routes->group('', ['filter' => ['auth', 'role:masyarakat,komunitas,admin,petugas']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'CitizenController::dashboard');
    $routes->get('laporan/buat', 'CitizenController::createReportForm');
    $routes->post('laporan/buat', 'CitizenController::storeReport');
    $routes->get('laporan', 'CitizenController::history');
    $routes->get('laporan/(:num)', 'CitizenController::detail/$1');
});

// Field Officer (Petugas) Portal routes
$routes->group('petugas', ['filter' => ['auth', 'role:petugas']], static function (RouteCollection $routes) {
    $routes->get('tugas', 'OfficerController::index');
    $routes->post('tugas/(:num)/update', 'OfficerController::submitUpdate/$1');
});

// Admin / Pengelola routes
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    $routes->get('rth', 'AdminController::rthIndex');
    $routes->post('rth', 'AdminController::rthStore');
    $routes->post('rth/(:num)/update', 'AdminController::rthUpdate/$1');
    $routes->post('rth/(:num)/toggle', 'AdminController::rthToggleStatus/$1');

    $routes->get('verifikasi', 'AdminController::verifyIndex');
    $routes->post('verifikasi/(:num)', 'AdminController::verifyAction/$1');

    $routes->get('penugasan', 'AdminController::assignIndex');
    $routes->post('penugasan/(:num)', 'AdminController::assignStore/$1');

    $routes->get('petugas', 'AdminController::officersIndex');
    $routes->post('petugas', 'AdminController::officerStore');
    $routes->post('petugas/(:num)/update', 'AdminController::officerUpdate/$1');
    $routes->post('petugas/(:num)/toggle', 'AdminController::officerToggle/$1');

    $routes->get('pemeriksaan', 'AdminController::inspectIndex');
    $routes->post('pemeriksaan/(:num)', 'AdminController::inspectAction/$1');

    $routes->get('audit-log', 'AdminController::auditLogIndex');
});
