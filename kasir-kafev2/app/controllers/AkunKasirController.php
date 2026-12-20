<?php

declare(strict_types=1);

class AkunKasirController extends Controller
{
    private AkunInternal $akunModel;

    public function __construct()
    {
        $this->akunModel = new AkunInternal();
    }

    /**
     * Menampilkan daftar akun kasir & form tambah/ubah (SD-08).
     */
    public function getDaftarKasir(): void
    {
        $user = $this->requireRole(['PEMILIK']);

        $daftarKasir = $this->akunModel->getAllKasir();
        $kasirEdit   = null;

        if (!empty($_GET['edit'])) {
            $kandidat = $this->akunModel->findById((int) $_GET['edit']);
            if ($kandidat !== null && $kandidat['role'] === 'KASIR') {
                $kasirEdit = $kandidat;
            }
        }

        $this->view('pemilik/akun_kasir', [
            'user'        => $user,
            'daftarKasir' => $daftarKasir,
            'kasirEdit'   => $kasirEdit,
            'success'     => $_SESSION['flash_success'] ?? null,
            'error'       => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
    }

    /**
     * Menyimpan akun kasir baru atau memperbarui akun kasir yang ada (SD-08).
     */
    public function simpanKasir(): void
    {
        $this->requireRole(['PEMILIK']);

        $idAkun = !empty($_POST['id_akun']) ? (int) $_POST['id_akun'] : null;
        if ($idAkun !== null && $idAkun <= 0) {
            $idAkun = null;
        }
        $redirectUrl = 'pemilik/akun-kasir' . ($idAkun !== null ? '?edit=' . $idAkun : '');

        $username = is_scalar($_POST['username'] ?? null) ? trim((string) $_POST['username']) : '';
        $email    = is_scalar($_POST['email'] ?? null) ? trim((string) $_POST['email']) : '';
        $password = is_scalar($_POST['password'] ?? null) ? (string) $_POST['password'] : '';
        $statusAktif = isset($_POST['status_aktif'])
            ? ((int) $_POST['status_aktif'] === 1 ? 1 : 0)
            : 1;

        if ($username === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Username dan format email yang valid wajib diisi.';
            $this->redirect($redirectUrl);
        }

        if (mb_strlen($username, 'UTF-8') > 50) {
            $_SESSION['flash_error'] = 'Username maksimal 50 karakter.';
            $this->redirect($redirectUrl);
        }

        if (mb_strlen($email, 'UTF-8') > 100) {
            $_SESSION['flash_error'] = 'Email maksimal 100 karakter.';
            $this->redirect($redirectUrl);
        }

        if ($idAkun === null && strlen($password) < 6) {
            $_SESSION['flash_error'] = 'Kata sandi akun kasir baru minimal 6 karakter.';
            $this->redirect($redirectUrl);
        }

        if ($idAkun !== null && $password !== '' && strlen($password) < 6) {
            $_SESSION['flash_error'] = 'Kata sandi baru minimal 6 karakter.';
            $this->redirect($redirectUrl);
        }

        if ($this->akunModel->isIdentifierExists($username, $email, $idAkun)) {
            $_SESSION['flash_error'] = 'Username atau email sudah digunakan oleh akun lain.';
            $this->redirect($redirectUrl);
        }

        try {
            $this->akunModel->simpanAtauUpdateKasir([
                'id_akun'      => $idAkun,
                'username'     => $username,
                'email'        => $email,
                'password'     => $password,
                'status_aktif' => $statusAktif,
            ]);
        } catch (Throwable $e) {
            error_log('[AkunKasirController::simpanKasir] ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal menyimpan data akun kasir. Pastikan panjang data sesuai dan tidak duplikat.';
            $this->redirect($redirectUrl);
        }

        $_SESSION['flash_success'] = $idAkun === null
            ? "Akun kasir '{$username}' berhasil ditambahkan."
            : "Data akun kasir '{$username}' berhasil diperbarui.";

        $this->redirect('pemilik/akun-kasir');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun kasir (AD-08).
     */
    public function ubahStatusKasir(): void
    {
        $this->requireRole(['PEMILIK']);

        $idKasir = (int) ($_POST['id_akun'] ?? 0);
        $aktif   = ((int) ($_POST['status_aktif'] ?? 0)) === 1;

        $target = $this->akunModel->findById($idKasir);
        if ($target === null || $target['role'] !== 'KASIR') {
            $_SESSION['flash_error'] = 'Akun kasir tidak ditemukan.';
            $this->redirect('pemilik/akun-kasir');
        }

        $this->akunModel->ubahStatusAktif($idKasir, $aktif);
        $label = $aktif ? 'diaktifkan' : 'dinonaktifkan';
        $_SESSION['flash_success'] = "Akun kasir '{$target['username']}' berhasil {$label}.";

        $this->redirect('pemilik/akun-kasir');
    }
}