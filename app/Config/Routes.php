<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ❌ MATIKAN AUTO ROUTE BIAR AMAN
$routes->setAutoRoute(false);

// =======================
// AUTH
// =======================
$routes->get('/', 'Auth::landing');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginProcess');

$routes->get('logout', 'Auth::logout');


// =======================
// DASHBOARD
// =======================
$routes->get('dashboard', 'Dashboard::index'); // admin
$routes->get('dashboard-guru', 'Dashboard::guru', ['filter' => 'guru']); // guru
$routes->get('dashboard-guru', 'DashboardGuru::index');


// =======================
// SISWA
// =======================
$routes->group('siswa', function ($routes) {
    $routes->get('/', 'Siswa::index');
    $routes->get('data', 'Siswa::data');
    $routes->get('tambah', 'Siswa::tambah');
    $routes->post('simpan', 'Siswa::simpan');
    $routes->get('edit/(:num)', 'Siswa::edit/$1');
    $routes->post('update/(:num)', 'Siswa::update/$1');
    $routes->get('hapus/(:num)', 'Siswa::hapus/$1');
});


// =======================
// GURU (CRUD ADMIN)
// =======================
$routes->group('guru', function ($routes) {
    $routes->get('data', 'Guru::data');
    $routes->get('tambah', 'Guru::tambah');
    $routes->post('simpan', 'Guru::simpan');
    $routes->get('edit/(:any)', 'Guru::edit/$1');
    $routes->post('update/(:any)', 'Guru::update/$1');
    $routes->get('hapus/(:any)', 'Guru::hapus/$1');

    $routes->get('login', 'Guru::login');
    $routes->post('loginProcess', 'Guru::loginProcess');
    $routes->get('logout', 'Guru::logout');
});


// =======================
// PRESENSI ADMIN (FULL)
// =======================
$routes->group('presensi', function ($routes) {
    $routes->get('/', 'Presensi::index');
    $routes->get('data', 'Presensi::data');
    $routes->get('tambah', 'Presensi::tambah');
    $routes->post('simpan', 'Presensi::simpan');
    $routes->get('riwayat', 'Presensi::riwayat');
});
$routes->get('laporan_preview', 'Laporan::laporan_preview');

// =======================
// PRESENSI GURU (TERBATAS)
// =======================
$routes->group('presensi', ['filter' => 'guru'], function ($routes) {
    $routes->get('edit/(:num)', 'Presensi::edit/$1');
    $routes->post('update/(:num)', 'Presensi::update/$1');
    $routes->get('cetak', 'Presensi::cetak');
});


// =======================
// JADWAL
// =======================
$routes->group('jadwal', function ($routes) {
    $routes->get('/', 'Jadwal::index');
    $routes->get('tambah', 'Jadwal::tambah');
    $routes->post('simpan', 'Jadwal::simpan');
    $routes->get('edit/(:num)', 'Jadwal::edit/$1');
    $routes->post('update/(:num)', 'Jadwal::update/$1');
    $routes->get('hapus/(:num)', 'Jadwal::hapus/$1');
});


// =======================
// API
// =======================
$routes->get('api/test', 'Api\PresensiApi::test');
$routes->post('api/presensi', 'Api\PresensiApi::store');;