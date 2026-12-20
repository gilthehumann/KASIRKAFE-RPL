<?php

declare(strict_types=1);

class PembayaranController extends Controller
{
    private Pembayaran $pembayaranModel;
    private Pesanan $pesananModel;
    private DetailPesanan $detailModel;
    private Menu $menuModel;
    private RiwayatStatusPesanan $riwayatModel;

    public function __construct()
    {
        $this->pembayaranModel = new Pembayaran();
        $this->pesananModel    = new Pesanan();
        $this->detailModel     = new DetailPesanan();
        $this->menuModel       = new Menu();
        $this->riwayatModel    = new RiwayatStatusPesanan();
    }

    /**
     * Menampilkan halaman tagihan QRIS untuk pesanan tertentu (SD-04).
     */
    public function halamanQRIS(): void
    {
        $kodePesanan = trim((string) ($_GET['kode'] ?? ''));
        if ($kodePesanan === '') {
            $this->redirect('menu');
        }

        $pesanan = $this->pesananModel->findByKode($kodePesanan);
        if ($pesanan === null) {
            $_SESSION['flash_error'] = 'Data pesanan tidak ditemukan.';
            $this->redirect('menu');
        }

        // Validasi hak akses sesi pembeli
        $pesananMilikPembeli = $_SESSION['pesanan_saya'] ?? [];
        if (!in_array($kodePesanan, $pesananMilikPembeli, true)) {
            $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke tagihan pesanan tersebut.';
            $this->redirect('menu');
        }

        // Jika sudah berhasil dibayar, langsung arahkan ke halaman pantau status
        if (($pesanan['status_pembayaran'] ?? '') === 'BERHASIL') {
            $this->redirect('pesanan/status?kode=' . urlencode($kodePesanan));
        }

        // Cek apakah waktu kedaluwarsa QRIS sudah lewat
        if (
            ($pesanan['status_pembayaran'] ?? '') === 'MENUNGGU_PEMBAYARAN'
            && !empty($pesanan['waktu_kedaluwarsa'])
            && strtotime((string) $pesanan['waktu_kedaluwarsa']) < time()
        ) {
            $this->pembayaranModel->tandaiGagalAtauKedaluwarsa((int) $pesanan['id_pembayaran'], 'KEDALUWARSA');
            $pesanan = $this->pesananModel->findByKode($kodePesanan);
        }

        // Opsi coba bayar ulang jika gagal/kedaluwarsa (AD-04)
        if (
            isset($_GET['ulang']) && $_GET['ulang'] === '1'
            && in_array($pesanan['status_pembayaran'] ?? '', ['GAGAL', 'KEDALUWARSA'], true)
        ) {
            $this->pembayaranModel->resetTagihanUlang((int) $pesanan['id_pembayaran']);
            $pesanan = $this->pesananModel->findByKode($kodePesanan);
        }

        $detailItems = $this->detailModel->getByPesananId((int) $pesanan['id_pesanan']);

        $this->view('pembeli/pembayaran_qris', [
            'pesanan'     => $pesanan,
            'detailItems' => $detailItems,
        ]);
    }

    /**
     * Menerima callback/webhook verifikasi QRIS (SD-04).
     * Mendukung payload JSON maupun form POST.
     */
    public function prosesCallbackQRIS(): void
    {
        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $refId       = trim((string) ($input['referensi_qris'] ?? $input['ref_id'] ?? ''));
        $statusBayar = strtoupper(trim((string) ($input['status_pembayaran'] ?? $input['status'] ?? '')));
        $waktuBayar  = trim((string) ($input['waktu_bayar'] ?? date('Y-m-d H:i:s')));

        if ($refId === '' || !in_array($statusBayar, ['BERHASIL', 'GAGAL', 'KEDALUWARSA'], true)) {
            $this->json([
                'success' => false,
                'message' => 'Parameter callback QRIS tidak valid.',
            ], 400);
        }

        $pembayaran = $this->pembayaranModel->findByReferensi($refId);
        if ($pembayaran === null) {
            $this->json([
                'success' => false,
                'message' => 'Referensi tagihan QRIS tidak ditemukan.',
            ], 404);
        }

        $idPembayaran = (int) $pembayaran['id_pembayaran'];
        $idPesanan    = (int) $pembayaran['id_pesanan'];
        $pesanan      = $this->pesananModel->findById($idPesanan);

        // Idempotency guard: cegah pemrosesan ganda jika callback masuk lebih dari sekali
        if ($pembayaran['status_pembayaran'] === 'BERHASIL') {
            $this->json([
                'success'      => true,
                'message'      => 'Pembayaran sudah terverifikasi sebelumnya.',
                'kode_pesanan' => $pesanan['kode_pesanan'] ?? '',
            ]);
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            if ($statusBayar === 'BERHASIL') {
                // 1. Update status pembayaran menjadi BERHASIL
                $this->pembayaranModel->konfirmasiBerhasil($idPembayaran, $refId, $waktuBayar);

                // 2. Teruskan status pesanan ke antrean kasir (MENUNGGU_DIPROSES)
                $statusLama = $pesanan['status_pesanan'] ?? 'MENUNGGU_PEMBAYARAN';
                $this->pesananModel->updateStatus($pesanan['kode_pesanan'], 'MENUNGGU_DIPROSES');

                // 3. Kurangi stok menu jika mode stok kuantitas aktif (SD-04)
                $items = $this->detailModel->getByPesananId($idPesanan);
                foreach ($items as $item) {
                    $this->menuModel->kurangiStok((int) $item['id_menu'], (int) $item['jumlah']);
                }

                // 4. Catat riwayat perubahan status otomatis oleh sistem
                $this->riwayatModel->catatPerubahanStatus(
                    $idPesanan,
                    $statusLama,
                    'MENUNGGU_DIPROSES',
                    null,
                    "Pembayaran QRIS terverifikasi ({$refId})"
                );
            } else {
                // Status GAGAL atau KEDALUWARSA
                $this->pembayaranModel->tandaiGagalAtauKedaluwarsa($idPembayaran, $statusBayar);
            }

            $db->commit();

            $this->json([
                'success'           => true,
                'message'           => "Status pembayaran diperbarui menjadi {$statusBayar}.",
                'status_pembayaran' => $statusBayar,
                'kode_pesanan'      => $pesanan['kode_pesanan'] ?? '',
            ]);
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }

            error_log('[PembayaranController::prosesCallbackQRIS] ' . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => 'Gagal memproses verifikasi QRIS. Silakan coba beberapa saat lagi.',
            ], 500);
        }
    }
}