<?php

declare(strict_types=1);

class MenuStokController extends Controller
{
    private Menu $menuModel;

    public function __construct()
    {
        $this->menuModel = new Menu();
    }

    public function index(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        $daftarMenu  = $this->menuModel->getAll();
        $kategori    = $this->menuModel->getAllKategori();
        $stokMenipis = $this->menuModel->getStokMenipis();
        $riwayatLog  = $this->menuModel->getRiwayatLog(20);

        $menuEdit = null;
        if (!empty($_GET['edit'])) {
            $idEdit = (int) $_GET['edit'];
            if ($idEdit > 0) {
                $menuEdit = $this->menuModel->findById($idEdit);
            }
        }

        $success = $_SESSION['flash_success'] ?? null;
        $error   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('kasir/menu_stok', [
            'user'        => $user,
            'daftarMenu'  => $daftarMenu,
            'kategori'    => $kategori,
            'stokMenipis' => $stokMenipis,
            'riwayatLog'  => $riwayatLog,
            'menuEdit'    => $menuEdit,
            'success'     => $success,
            'error'       => $error,
        ]);
    }

    public function simpanMenu(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('menu-stok');
        }

        $idMenu             = (int) ($_POST['id_menu'] ?? 0);
        $kodeMenu           = strtoupper(trim((string) ($_POST['kode_menu'] ?? '')));
        $idKategori         = (int) ($_POST['id_kategori'] ?? 0);
        $namaMenu           = trim((string) ($_POST['nama_menu'] ?? ''));
        $deskripsi          = trim((string) ($_POST['deskripsi'] ?? ''));
        $harga              = (float) ($_POST['harga'] ?? 0);
        $pakaiStokKuantitas = isset($_POST['pakai_stok_kuantitas']) ? 1 : 0;
        $stokKuantitas      = max(0, (int) ($_POST['stok_kuantitas'] ?? 0));
        $batasMinimumStok   = max(0, (int) ($_POST['batas_minimum_stok'] ?? 5));
        $statusTersedia     = (int) ($_POST['status_tersedia'] ?? 1) === 1 ? 1 : 0;
        $statusAktif        = (int) ($_POST['status_aktif'] ?? 1) === 1 ? 1 : 0;

        $redirectPath = 'menu-stok' . ($idMenu > 0 ? '?edit=' . $idMenu : '');

        if ($kodeMenu === '' || $namaMenu === '' || $idKategori <= 0 || $harga < 0) {
            $_SESSION['flash_error'] = 'Kode menu, kategori, nama menu, dan harga wajib diisi dengan benar.';
            $this->redirect($redirectPath);
        }

        if ($this->menuModel->kodeMenuExists($kodeMenu, $idMenu > 0 ? $idMenu : null)) {
            $_SESSION['flash_error'] = 'Kode menu "' . $kodeMenu . '" sudah digunakan oleh menu lain.';
            $this->redirect($redirectPath);
        }

        $menuLama = $idMenu > 0 ? $this->menuModel->findById($idMenu) : null;
        if ($idMenu > 0 && $menuLama === null) {
            $_SESSION['flash_error'] = 'Data menu yang akan diubah tidak ditemukan.';
            $this->redirect('menu-stok');
        }

        if ($pakaiStokKuantitas === 1 && $stokKuantitas === 0) {
            $statusTersedia = 0;
        }

        $payload = [
            'id_kategori'          => $idKategori,
            'kode_menu'            => $kodeMenu,
            'nama_menu'            => $namaMenu,
            'deskripsi'            => $deskripsi !== '' ? $deskripsi : null,
            'harga'                => $harga,
            'pakai_stok_kuantitas' => $pakaiStokKuantitas,
            'stok_kuantitas'       => $stokKuantitas,
            'batas_minimum_stok'   => $batasMinimumStok,
            'status_tersedia'      => $statusTersedia,
            'status_aktif'         => $statusAktif,
        ];

        if ($idMenu > 0) {
            $this->menuModel->update($idMenu, $payload);

            $sebelum = 'Harga Rp ' . number_format((float) $menuLama['harga'], 0, ',', '.')
                . ' | Stok ' . (int) $menuLama['stok_kuantitas'];
            $sesudah = 'Harga Rp ' . number_format($harga, 0, ',', '.')
                . ' | Stok ' . $stokKuantitas;

            $this->menuModel->catatLog($idMenu, $user, 'EDIT_MENU', $sebelum, $sesudah);
            $_SESSION['flash_success'] = 'Data menu "' . $namaMenu . '" berhasil diperbarui.';
        } else {
            $newId = $this->menuModel->create($payload);
            $sesudah = 'Harga Rp ' . number_format($harga, 0, ',', '.')
                . ' | Stok ' . $stokKuantitas;

            $this->menuModel->catatLog($newId, $user, 'TAMBAH_MENU', '-', $sesudah);
            $_SESSION['flash_success'] = 'Menu baru "' . $namaMenu . '" berhasil ditambahkan.';
        }

        $this->redirect('menu-stok');
    }

    public function updateStok(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('menu-stok');
        }

        $idMenu   = (int) ($_POST['id_menu'] ?? 0);
        $stokBaru = max(0, (int) ($_POST['stok_baru'] ?? 0));

        $menu = $this->menuModel->findById($idMenu);
        if ($menu === null) {
            $_SESSION['flash_error'] = 'Menu tidak ditemukan.';
            $this->redirect('menu-stok');
        }

        $stokLama = (int) $menu['stok_kuantitas'];
        $this->menuModel->updateStok($idMenu, $stokBaru);
        $this->menuModel->catatLog(
            $idMenu,
            $user,
            'UPDATE_STOK',
            'Stok: ' . $stokLama,
            'Stok: ' . $stokBaru
        );

        $_SESSION['flash_success'] = 'Stok "' . $menu['nama_menu'] . '" diperbarui menjadi ' . $stokBaru . '.';
        $this->redirect('menu-stok');
    }

    public function ubahKetersediaan(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('menu-stok');
        }

        $idMenu         = (int) ($_POST['id_menu'] ?? 0);
        $statusTersedia = (int) ($_POST['status_tersedia'] ?? 0) === 1 ? 1 : 0;

        $menu = $this->menuModel->findById($idMenu);
        if ($menu === null) {
            $_SESSION['flash_error'] = 'Menu tidak ditemukan.';
            $this->redirect('menu-stok');
        }

        $statusLamaLabel = (int) $menu['status_tersedia'] === 1 ? 'Tersedia' : 'Tidak Tersedia';
        $statusBaruLabel = $statusTersedia === 1 ? 'Tersedia' : 'Tidak Tersedia';

        $this->menuModel->toggleTersedia($idMenu, $statusTersedia);
        $this->menuModel->catatLog(
            $idMenu,
            $user,
            'UBAH_KETERSEDIAAN',
            $statusLamaLabel,
            $statusBaruLabel
        );

        $_SESSION['flash_success'] = 'Status "' . $menu['nama_menu'] . '" diubah menjadi ' . $statusBaruLabel . '.';
        $this->redirect('menu-stok');
    }
}
