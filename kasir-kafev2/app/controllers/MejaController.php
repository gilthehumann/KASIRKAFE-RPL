<?php

declare(strict_types=1);

class MejaController extends Controller
{
    private Meja $mejaModel;

    public function __construct()
    {
        $this->mejaModel = new Meja();
    }

    /**
     * Halaman awal (root): menampilkan daftar QR meja uji atau instruksi scan QR.
     */
    public function index(): void
    {
        $daftarMeja = $this->mejaModel->getAllAktif();
        $mejaAktif  = $_SESSION['meja_aktif'] ?? null;

        $this->view('pembeli/scan_meja', [
            'daftarMeja' => $daftarMeja,
            'mejaAktif'  => $mejaAktif,
            'error'      => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    /**
     * Memvalidasi parameter kode_meja / qr_token dari hasil scan QR Code (SD-01).
     * Contoh URL QR: /scan?meja=MJ-01 atau /scan?token=QR-TOKEN-MEJA-01-SECURE
     */
    public function validasiMeja(): void
    {
        $kodeAtauToken = trim((string) ($_GET['token'] ?? $_GET['meja'] ?? ''));
        $dataMeja = $this->mejaModel->getMejaByKode($kodeAtauToken);

        if ($dataMeja === null) {
            $_SESSION['flash_error'] = 'QR Code meja tidak valid atau tidak aktif. Silakan pindai ulang QR Code yang tersedia di meja Anda.';
            $this->redirect('/');
        }

        $_SESSION['meja_aktif'] = [
            'id_meja'    => (int) $dataMeja['id_meja'],
            'kode_meja'  => $dataMeja['kode_meja'],
            'nomor_meja' => $dataMeja['nomor_meja'],
        ];

        $this->redirect('menu');
    }
}