<?php

declare(strict_types=1);

class PesananController extends Controller
{
    private Pesanan $pesananModel;
    private DetailPesanan $detailModel;
    private Pembayaran $pembayaranModel;
    private Menu $menuModel;
    private RiwayatStatusPesanan $riwayatModel;

    public function __construct()
    {
        $this->pesananModel    = new Pesanan();
        $this->detailModel     = new DetailPesanan();
        $this->pembayaranModel = new Pembayaran();
        $this->menuModel       = new Menu();
        $this->riwayatModel    = new RiwayatStatusPesanan();
    }

    /**
     * Memproses checkout pesanan tamu (SD-03).
     * Mendukung payload JSON (AJAX fetch) maupun form POST standar.
     */
    public function prosesCheckout(): void
    {
        $isJsonRequest = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
        $input = $isJsonRequest
            ? (json_decode((string) file_get_contents('php://input'), true) ?? [])
            : $_POST;
        if (!is_array($input)) {
            $input = [];
        }

        $mejaAktif = $_SESSION['meja_aktif'] ?? null;
        if ($mejaAktif === null) {
            $msg = 'Sesi meja tidak ditemukan. Silakan scan QR Code meja terlebih dahulu.';
            if ($isJsonRequest) {
                $this->json(['success' => false, 'message' => $msg], 400);
            }
            $_SESSION['flash_error'] = $msg;
            $this->redirect('/');
        }

        $namaPemesan = is_scalar($input['nama_pemesan'] ?? null)
            ? trim((string) $input['nama_pemesan'])
            : '';

        $rawItems = $input['items'] ?? [];
        if (is_string($rawItems)) {
            $decoded = json_decode($rawItems, true);
            $rawItems = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($rawItems)) {
            $rawItems = [];
        }

        if ($namaPemesan === '') {
            $msg = 'Nama pemesan wajib diisi sebelum checkout.';
            if ($isJsonRequest) {
                $this->json(['success' => false, 'message' => $msg], 422);
            }
            $_SESSION['flash_error'] = $msg;
            $this->redirect('menu');
        }

        if (mb_strlen($namaPemesan, 'UTF-8') > 100) {
            $msg = 'Nama pemesan maksimal 100 karakter.';
            if ($isJsonRequest) {
                $this->json(['success' => false, 'message' => $msg], 422);
            }
            $_SESSION['flash_error'] = $msg;
            $this->redirect('menu');
        }

        $hasilValidasi = $this->menuModel->validasiStokDanKetersediaan($rawItems);
        if (!$hasilValidasi['valid']) {
            $msg = implode(' ', $hasilValidasi['errors']);
            if ($isJsonRequest) {
                $this->json(['success' => false, 'message' => $msg, 'errors' => $hasilValidasi['errors']], 422);
            }
            $_SESSION['flash_error'] = $msg;
            $this->redirect('menu');
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            $kodePesanan = $this->pesananModel->generateKodePesanan();
            $idPesanan   = $this->pesananModel->buatPesananBaru(
                $kodePesanan,
                (int) $mejaAktif['id_meja'],
                $namaPemesan,
                (float) $hasilValidasi['total'],
                'MENUNGGU_PEMBAYARAN'
            );

            $this->detailModel->simpanBatch($idPesanan, $hasilValidasi['items']);
            $this->pembayaranModel->buatTagihanQRIS($idPesanan, (float) $hasilValidasi['total']);
            $this->riwayatModel->catatPerubahanStatus(
                $idPesanan,
                null,
                'MENUNGGU_PEMBAYARAN',
                null,
                'Pesanan dibuat melalui QR Meja ' . $mejaAktif['nomor_meja']
            );

            $db->commit();

            $_SESSION['pesanan_saya'][] = $kodePesanan;
            $redirectUrl = BASE_URL . '/pembayaran?kode=' . urlencode($kodePesanan);

            if ($isJsonRequest) {
                $this->json([
                    'success'      => true,
                    'message'      => 'Pesanan berhasil dibuat, silakan lanjutkan pembayaran QRIS.',
                    'kode_pesanan' => $kodePesanan,
                    'redirect_url' => $redirectUrl,
                ]);
            }

            $this->redirect('pembayaran?kode=' . urlencode($kodePesanan));
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }

            error_log('[PesananController::prosesCheckout] ' . $e->getMessage());
            $msg = 'Terjadi kesalahan sistem saat memproses pesanan. Silakan coba beberapa saat lagi.';
            if ($isJsonRequest) {
                $this->json(['success' => false, 'message' => $msg], 500);
            }
            $_SESSION['flash_error'] = $msg;
            $this->redirect('menu');
        }
    }

    /**
     * Halaman pemantauan status pesanan milik pembeli (AD-05 & SD-05).
     */
    public function getStatusPesanan(): void
    {
        $kodePesanan = trim((string) ($_GET['kode'] ?? ''));
        if ($kodePesanan === '') {
            $this->redirect('menu');
        }

        $pesananMilikPembeli = $_SESSION['pesanan_saya'] ?? [];
        if (!in_array($kodePesanan, $pesananMilikPembeli, true)) {
            $_SESSION['flash_error'] = 'Akses ditolak: Pesanan tidak ditemukan pada sesi perangkat Anda.';
            $this->redirect('menu');
        }

        $pesanan = $this->pesananModel->findByKode($kodePesanan);
        if ($pesanan === null) {
            $_SESSION['flash_error'] = 'Data pesanan tidak ditemukan.';
            $this->redirect('menu');
        }

        $detailItems   = $this->detailModel->getByPesananId((int) $pesanan['id_pesanan']);
        $riwayatStatus = $this->riwayatModel->getByPesananId((int) $pesanan['id_pesanan']);

        $this->view('pembeli/status_pesanan', [
            'pesanan'       => $pesanan,
            'detailItems'   => $detailItems,
            'riwayatStatus' => $riwayatStatus,
        ]);
    }

    /**
     * Endpoint JSON polling berkala untuk pembaruan status real-time di halaman pembeli (AD-05).
     */
    public function apiStatusPesanan(): void
    {
        $kodePesanan = trim((string) ($_GET['kode'] ?? ''));
        $pesananMilikPembeli = $_SESSION['pesanan_saya'] ?? [];

        if ($kodePesanan === '' || !in_array($kodePesanan, $pesananMilikPembeli, true)) {
            $this->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $pesanan = $this->pesananModel->findByKode($kodePesanan);
        if ($pesanan === null) {
            $this->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $riwayatStatus = $this->riwayatModel->getByPesananId((int) $pesanan['id_pesanan']);

        $this->json([
            'success'           => true,
            'kode_pesanan'      => $pesanan['kode_pesanan'],
            'status_pembayaran' => $pesanan['status_pembayaran'],
            'status_pesanan'    => $pesanan['status_pesanan'],
            'waktu_bayar'       => $pesanan['waktu_bayar'],
            'waktu_selesai'     => $pesanan['waktu_selesai'],
            'riwayat_status'    => $riwayatStatus,
        ]);
    }

    /**
     * Menampilkan daftar pesanan terbayar. Kasir mengelola, Pemilik hanya memantau.
     */
    public function daftarPesananMasuk(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        $daftarPesanan = $this->pesananModel->getPesananByStatusBayar('BERHASIL');
        foreach ($daftarPesanan as &$item) {
            $item['items'] = $this->detailModel->getByPesananId((int) $item['id_pesanan']);
        }
        unset($item);

        $this->view('kasir/pesanan_masuk', [
            'user'          => $user,
            'daftarPesanan' => $daftarPesanan,
            'success'       => $_SESSION['flash_success'] ?? null,
            'error'         => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
    }

    /**
     * Memperbarui status pemrosesan pesanan khusus oleh Kasir & mencatat audit riwayat (SD-13).
     */
    public function ubahStatusPesanan(): void
    {
        // PSN-20: Hanya Kasir yang berhak mengubah status pesanan
        $user = $this->requireRole(['KASIR']);

        $kodePesanan  = trim((string) ($_POST['kode_pesanan'] ?? ''));
        $statusBaru   = strtoupper(trim((string) ($_POST['status_baru'] ?? '')));
        $catatanBatal = trim((string) ($_POST['catatan_batal'] ?? ''));

        $statusDiizinkan = ['MENUNGGU_DIPROSES', 'DIPROSES', 'SIAP', 'SELESAI', 'DIBATALKAN'];
        if ($kodePesanan === '' || !in_array($statusBaru, $statusDiizinkan, true)) {
            $_SESSION['flash_error'] = 'Kode pesanan atau status tujuan tidak valid.';
            $this->redirect('kasir/pesanan');
        }

        $pesanan = $this->pesananModel->findByKode($kodePesanan);
        if ($pesanan === null) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('kasir/pesanan');
        }

        if (($pesanan['status_pembayaran'] ?? '') !== 'BERHASIL') {
            $_SESSION['flash_error'] = 'Pesanan belum terbayar tidak dapat diproses.';
            $this->redirect('kasir/pesanan');
        }

        // PSN-14 & PSN-15: Whitelist transisi status berurutan (tidak boleh loncat atau mundur)
        $transisiValid = [
            'MENUNGGU_DIPROSES' => ['DIPROSES', 'DIBATALKAN'],
            'DIPROSES'          => ['SIAP', 'DIBATALKAN'],
            'SIAP'              => ['SELESAI'],
            'SELESAI'           => [],
            'DIBATALKAN'        => [],
        ];

        $statusSebelumnya = (string) $pesanan['status_pesanan'];
        if (
            !isset($transisiValid[$statusSebelumnya])
            || !in_array($statusBaru, $transisiValid[$statusSebelumnya], true)
        ) {
            $_SESSION['flash_error'] = "Perubahan status dari '{$statusSebelumnya}' ke '{$statusBaru}' tidak diizinkan.";
            $this->redirect('kasir/pesanan');
        }

        if ($statusBaru === 'DIBATALKAN' && $catatanBatal === '') {
            $_SESSION['flash_error'] = 'Alasan pembatalan wajib diisi saat membatalkan pesanan.';
            $this->redirect('kasir/pesanan');
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            $berhasilUpdate = $this->pesananModel->updateStatus(
                $kodePesanan,
                $statusBaru,
                $statusBaru === 'DIBATALKAN' ? $catatanBatal : null,
                $statusSebelumnya
            );

            if (!$berhasilUpdate) {
                $db->rollBack();
                $_SESSION['flash_error'] = 'Status pesanan sudah berubah. Silakan muat ulang halaman.';
                $this->redirect('kasir/pesanan');
            }

            if ($statusBaru === 'DIBATALKAN') {
                $items = $this->detailModel->getByPesananId((int) $pesanan['id_pesanan']);
                foreach ($items as $item) {
                    $this->menuModel->kembalikanStok((int) $item['id_menu'], (int) $item['jumlah']);
                }
            }

            $keterangan = $statusBaru === 'DIBATALKAN'
                ? "Dibatalkan oleh {$user['username']}: {$catatanBatal}"
                : "Diperbarui menjadi {$statusBaru} oleh {$user['username']}";

            $this->riwayatModel->catatPerubahanStatus(
                (int) $pesanan['id_pesanan'],
                $statusSebelumnya,
                $statusBaru,
                (int) $user['id_akun'],
                $keterangan
            );

            $db->commit();
            $_SESSION['flash_success'] = "Status pesanan {$kodePesanan} berhasil diubah menjadi {$statusBaru}.";
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }
            error_log('[PesananController::ubahStatusPesanan] ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal memperbarui status pesanan. Silakan coba lagi.';
        }

        $this->redirect('kasir/pesanan');
    }

    /**
     * Menampilkan riwayat transaksi untuk Kasir & Pemilik dengan pencarian/filter (AD-11 & SD-11).
     */
    public function getRiwayatTransaksi(): void
    {
        $user = $this->requireRole(['KASIR', 'PEMILIK']);

        $filter = [
            'keyword'           => trim((string) ($_GET['keyword'] ?? '')),
            'tanggal'           => trim((string) ($_GET['tanggal'] ?? '')),
            'status_pesanan'    => trim((string) ($_GET['status_pesanan'] ?? '')),
            'status_pembayaran' => trim((string) ($_GET['status_pembayaran'] ?? '')),
        ];

        $daftarTransaksi = $this->pesananModel->getDaftarTransaksi($filter);

        $detailTerpilih  = null;
        $itemsTerpilih   = [];
        $riwayatTerpilih = [];
        if (!empty($_GET['detail'])) {
            $detailTerpilih = $this->pesananModel->findByKode((string) $_GET['detail']);
            if ($detailTerpilih !== null) {
                $itemsTerpilih   = $this->detailModel->getByPesananId((int) $detailTerpilih['id_pesanan']);
                $riwayatTerpilih = $this->riwayatModel->getByPesananId((int) $detailTerpilih['id_pesanan']);
            }
        }

        $this->view('kasir/riwayat_transaksi', [
            'user'            => $user,
            'daftarTransaksi' => $daftarTransaksi,
            'filter'          => $filter,
            'detailTerpilih'  => $detailTerpilih,
            'itemsTerpilih'   => $itemsTerpilih,
            'riwayatTerpilih' => $riwayatTerpilih,
        ]);
    }
}