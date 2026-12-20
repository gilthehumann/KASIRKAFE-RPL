<?php

declare(strict_types=1);

class AuthController extends Controller
{
    private AkunInternal $akunModel;

    public function __construct()
    {
        $this->akunModel = new AkunInternal();
    }

    /**
     * Menampilkan form login internal atau mengarahkan jika sesi masih aktif & valid.
     */
    public function formLogin(): void
    {
        if (isset($_SESSION['internal_user']) && is_array($_SESSION['internal_user'])) {
            $timeout = defined('SESSION_IDLE_TIMEOUT') ? (int) SESSION_IDLE_TIMEOUT : 900;
            if (isset($_SESSION['last_activity']) && (time() - (int) $_SESSION['last_activity']) > $timeout) {
                unset($_SESSION['internal_user'], $_SESSION['last_activity']);
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }
                $_SESSION['flash_error'] = 'Sesi berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.';
            } else {
                $idAkun      = (int) ($_SESSION['internal_user']['id_akun'] ?? 0);
                $akunTerbaru = $idAkun > 0 ? $this->akunModel->findById($idAkun) : null;

                if ($akunTerbaru !== null && (int) ($akunTerbaru['status_aktif'] ?? 0) === 1) {
                    $_SESSION['internal_user'] = [
                        'id_akun'  => (int) $akunTerbaru['id_akun'],
                        'username' => (string) $akunTerbaru['username'],
                        'email'    => (string) $akunTerbaru['email'],
                        'role'     => (string) $akunTerbaru['role'],
                    ];
                    $_SESSION['last_activity'] = time();

                    if ($akunTerbaru['role'] === 'PEMILIK') {
                        $this->redirect('pemilik/dashboard');
                    }
                    $this->redirect('kasir/pesanan');
                }

                unset($_SESSION['internal_user'], $_SESSION['last_activity']);
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }
                if (empty($_SESSION['flash_error'])) {
                    $_SESSION['flash_error'] = 'Akun Anda telah dinonaktifkan atau tidak ditemukan. Silakan hubungi Pemilik.';
                }
            }
        }

        $error = $_SESSION['flash_error'] ?? null;
        if ($error === null && isset($_GET['expired']) && $_GET['expired'] === '1') {
            $error = 'Sesi berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.';
        }
        if ($error === null && isset($_GET['nonaktif']) && $_GET['nonaktif'] === '1') {
            $error = 'Akun Anda telah dinonaktifkan atau tidak ditemukan. Silakan hubungi Pemilik.';
        }

        $this->view('auth/login', [
            'error'   => $error,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    /**
     * Memproses autentikasi username/email & password (SD-06).
     */
    public function autentikasiInternal(): void
    {
        $identifier = is_scalar($_POST['identifier'] ?? $_POST['username'] ?? null)
            ? trim((string) ($_POST['identifier'] ?? $_POST['username']))
            : '';
        $password = is_scalar($_POST['password'] ?? null) ? (string) $_POST['password'] : '';

        if ($identifier === '' || $password === '') {
            $_SESSION['flash_error'] = 'Username/email dan kata sandi wajib diisi.';
            $this->redirect('login');
        }

        $akun = $this->akunModel->getAkunByIdentifier($identifier);
        if ($akun === null || !$this->akunModel->verifikasiKredensial($password, $akun)) {
            $_SESSION['flash_error'] = 'Kredensial tidak valid atau akun dalam status nonaktif.';
            $this->redirect('login');
        }

        session_regenerate_id(true);
        $_SESSION['internal_user'] = [
            'id_akun'  => (int) $akun['id_akun'],
            'username' => (string) $akun['username'],
            'email'    => (string) $akun['email'],
            'role'     => (string) $akun['role'],
        ];
        $_SESSION['last_activity'] = time();

        if ($akun['role'] === 'PEMILIK') {
            $this->redirect('pemilik/dashboard');
        }

        $this->redirect('kasir/pesanan');
    }

    /**
     * Mengakhiri sesi autentikasi internal (AD-14 & SD-14).
     */
    public function logout(): void
    {
        unset($_SESSION['internal_user'], $_SESSION['last_activity']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['flash_success'] = 'Anda telah berhasil keluar dari sistem.';
        $this->redirect('login');
    }
}