<?php

declare(strict_types=1);

class Controller
{
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $fullPath = __DIR__ . '/../views/' . $viewPath . '.php';

        if (!file_exists($fullPath)) {
            http_response_code(500);
            die("View tidak ditemukan: {$viewPath}");
        }

        require $fullPath;
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        $target = $cleanPath === '' ? (BASE_URL . '/') : (BASE_URL . '/' . $cleanPath);
        header("Location: {$target}");
        exit;
    }

    /**
     * Memastikan pengguna internal sudah login, sesi belum idle (>15 menit),
     * akun masih aktif di database, dan memiliki role yang diizinkan (RBAC).
     */
    protected function requireRole(array $allowedRoles = ['PEMILIK', 'KASIR']): array
    {
        // 1. Cek keberadaan sesi (JANGAN timpa pesan flash yang sudah diset, mis. pesan sesi berakhir)
        if (!isset($_SESSION['internal_user']) || !is_array($_SESSION['internal_user'])) {
            if (empty($_SESSION['flash_error'])) {
                $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
            }
            $this->redirect('login');
        }

        // 2. Cek idle timeout (LGN-14 & LGN-15)
        $timeout = defined('SESSION_IDLE_TIMEOUT') ? (int) SESSION_IDLE_TIMEOUT : 900;
        if (isset($_SESSION['last_activity']) && (time() - (int) $_SESSION['last_activity']) > $timeout) {
            unset($_SESSION['internal_user'], $_SESSION['last_activity']);
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['flash_error'] = 'Sesi berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.';
            $this->redirect('login');
        }

        // 3. Validasi ulang status_aktif dan role terbaru ke database (AKN-21)
        $sessionUser = $_SESSION['internal_user'];
        $idAkun      = (int) ($sessionUser['id_akun'] ?? 0);
        $akunModel   = new AkunInternal();
        $akunTerbaru = $idAkun > 0 ? $akunModel->findById($idAkun) : null;

        if ($akunTerbaru === null || (int) ($akunTerbaru['status_aktif'] ?? 0) !== 1) {
            unset($_SESSION['internal_user'], $_SESSION['last_activity']);
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['flash_error'] = 'Akun Anda telah dinonaktifkan atau tidak ditemukan. Silakan hubungi Pemilik.';
            $this->redirect('login');
        }

        // Sinkronkan sesi dengan data terbaru dan perbarui waktu aktivitas terakhir
        $user = [
            'id_akun'  => (int) $akunTerbaru['id_akun'],
            'username' => (string) $akunTerbaru['username'],
            'email'    => (string) $akunTerbaru['email'],
            'role'     => (string) $akunTerbaru['role'],
        ];
        $_SESSION['internal_user'] = $user;
        $_SESSION['last_activity'] = time();

        // 4. Validasi hak akses peran (RBAC)
        $role = (string) ($user['role'] ?? '');
        if (!in_array($role, $allowedRoles, true)) {
            http_response_code(403);
            die('Akses ditolak: Peran akun Anda tidak memiliki izin untuk halaman ini.');
        }

        return $user;
    }
}