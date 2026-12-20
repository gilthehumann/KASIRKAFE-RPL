<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/init.php';

$router = new Router();

// --- 1. RUTE PEMBELI (GUEST VIA QR CODE MEJA) ---
$router->get('/', 'MejaController', 'index');
$router->get('/scan', 'MejaController', 'validasiMeja');
$router->get('/menu', 'MenuController', 'index');
$router->post('/api/menu/cek-stok', 'MenuController', 'cekKetersediaanItem');
$router->post('/checkout', 'PesananController', 'prosesCheckout');
$router->get('/pembayaran', 'PembayaranController', 'halamanQRIS');
$router->post('/api/qris/callback', 'PembayaranController', 'prosesCallbackQRIS');
$router->get('/pesanan/status', 'PesananController', 'getStatusPesanan');
$router->get('/api/pesanan/status', 'PesananController', 'apiStatusPesanan');

// --- 2. RUTE AUTENTIKASI INTERNAL (KASIR & PEMILIK) ---
$router->get('/login', 'AuthController', 'formLogin');
$router->post('/login', 'AuthController', 'autentikasiInternal');
$router->get('/logout', 'AuthController', 'logout');

// --- 3. RUTE KASIR & PEMILIK (OPERASIONAL) ---
$router->get('/kasir/pesanan', 'PesananController', 'daftarPesananMasuk');
$router->post('/kasir/pesanan/ubah-status', 'PesananController', 'ubahStatusPesanan');
$router->get('/riwayat-transaksi', 'PesananController', 'getRiwayatTransaksi');
$router->get('/menu-stok', 'MenuStokController', 'index');
$router->post('/menu-stok/simpan', 'MenuStokController', 'simpanMenu');
$router->post('/menu-stok/update-stok', 'MenuStokController', 'updateStok');
$router->post('/menu-stok/toggle-tersedia', 'MenuStokController', 'ubahKetersediaan');

// --- 4. RUTE KHUSUS PEMILIK ---
$router->get('/pemilik/dashboard', 'DashboardController', 'getRingkasanHariIni');
$router->get('/pemilik/akun-kasir', 'AkunKasirController', 'getDaftarKasir');
$router->post('/pemilik/akun-kasir/simpan', 'AkunKasirController', 'simpanKasir');
$router->post('/pemilik/akun-kasir/status', 'AkunKasirController', 'ubahStatusKasir');
$router->get('/pemilik/laporan', 'LaporanController', 'generateLaporan');
$router->get('/pemilik/laporan/ekspor', 'LaporanController', 'eksporLaporan');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
