<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek idle timeout khusus sesi internal (Kasir & Pemilik)
if (isset($_SESSION['internal_user'], $_SESSION['last_activity'])) {
    if ((time() - (int) $_SESSION['last_activity']) > SESSION_IDLE_TIMEOUT) {
        unset($_SESSION['internal_user'], $_SESSION['last_activity']);
        session_regenerate_id(true);
        $_SESSION['flash_error'] = 'Sesi berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.';
    } else {
        $_SESSION['last_activity'] = time();
    }
}

// Autoloader otomatis untuk Core, Model, dan Controller
spl_autoload_register(function (string $className): void {
    $directories = [
        __DIR__ . '/core/',
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});