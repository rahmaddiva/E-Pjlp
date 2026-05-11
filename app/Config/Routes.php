<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 * 
 * Konfigurasi Routing e-Kinerja PJLP
 */

// ====================================
// ROUTE PUBLIK (Tanpa Autentikasi)
// ====================================
$routes->get('/login', 'AuthController::loginForm');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logoutRedirect');
$routes->post('/logout', 'AuthController::logout');

// ====================================
// ROUTE TERPROTEKSI (Wajib Login)
// ====================================
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('/', 'DashboardController::index');
    $routes->get('/dashboard', 'DashboardController::index');

    // === ROUTE PJLP ===
    // Laporan Kinerja
    $routes->get('/laporan-kinerja', 'LaporanKinerjaController::index');
    $routes->get('/laporan-kinerja/data', 'LaporanKinerjaController::getData');
    $routes->post('/laporan-kinerja/simpan', 'LaporanKinerjaController::simpan');
    $routes->delete('/laporan-kinerja/hapus/(:num)', 'LaporanKinerjaController::hapus/$1');
    $routes->get('/laporan-kinerja/cetak-pdf', 'LaporanKinerjaController::cetakPdf');

    // Dispensasi
    $routes->get('/dispensasi', 'DispensasiController::index');
    $routes->get('/dispensasi/data', 'DispensasiController::getData');
    $routes->post('/dispensasi/ajukan', 'DispensasiController::ajukan');

    // Profil (semua user bisa edit profil sendiri)
    $routes->get('/profil', 'ProfilController::index');
    $routes->post('/profil/update', 'ProfilController::update');
    $routes->post('/profil/upload-foto', 'ProfilController::uploadFoto');
    $routes->post('/profil/ganti-password', 'ProfilController::gantiPassword');
});

// ====================================
// ROUTE ADMIN / VERIFIKATOR
// ====================================
$routes->group('admin', ['filter' => 'role:verifikator'], function ($routes) {
    // Verifikasi Laporan (card-based)
    $routes->get('verifikasi-laporan', 'Admin\VerifikasiController::index');
    $routes->get('verifikasi-laporan/detail/(:num)', 'Admin\VerifikasiController::detail/$1');
    $routes->post('verifikasi-laporan/paraf', 'Admin\VerifikasiController::paraf');
    $routes->post('verifikasi-laporan/batch-approve', 'Admin\VerifikasiController::batchApprove');

    // Manajemen Pengguna
    $routes->get('pengguna', 'Admin\PenggunaController::index');
    $routes->get('pengguna/data', 'Admin\PenggunaController::getData');
    $routes->post('pengguna/simpan', 'Admin\PenggunaController::simpan');
    $routes->post('pengguna/update/(:num)', 'Admin\PenggunaController::update/$1');
    $routes->delete('pengguna/hapus/(:num)', 'Admin\PenggunaController::hapus/$1');

    // Kelola Dispensasi
    $routes->get('dispensasi', 'Admin\DispensasiController::index');
    $routes->get('dispensasi/data', 'Admin\DispensasiController::getData');
    $routes->post('dispensasi/proses', 'Admin\DispensasiController::proses');

    // Pengaturan Sistem / Cut-Off
    $routes->get('pengaturan', 'Admin\PengaturanController::index');
    $routes->post('pengaturan/simpan', 'Admin\PengaturanController::simpan');
});
