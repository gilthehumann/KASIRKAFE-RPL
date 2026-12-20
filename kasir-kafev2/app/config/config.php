<?php

declare(strict_types=1);

// Deteksi otomatis Base URL pada Laragon
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath  = rtrim($scriptDir, '/');

define('BASE_URL', $protocol . $host . $basePath);

// Konfigurasi Database MySQL (Default Laragon)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_kasir_kafe');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Konfigurasi Keamanan Sesi Internal & Batas Waktu QRIS
define('SESSION_IDLE_TIMEOUT', 900); // 15 menit idle timeout (AD-06 / UML)
define('QRIS_EXPIRY_MINUTES', 15);   // Batas waktu bayar QRIS 15 menit (AD-04)

date_default_timezone_set('Asia/Jakarta');