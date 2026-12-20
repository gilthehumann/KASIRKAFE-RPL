<?php

declare(strict_types=1);

class MenuController extends Controller
{
    private Menu $menuModel;
    private Kategori $kategoriModel;

    public function __construct()
    {
        $this->menuModel     = new Menu();
        $this->kategoriModel = new Kategori();
    }

    /**
     * Menampilkan katalog menu berdasarkan sesi meja aktif (SD-02).
     */
    public function index(): void
    {
        if (empty($_SESSION['meja_aktif'])) {
            $_SESSION['flash_error'] = 'Silakan pilih atau pindai QR Code meja terlebih dahulu sebelum memesan.';
            $this->redirect('/');
        }

        $idKategori = isset($_GET['kategori']) ? (int) $_GET['kategori'] : null;
        $kategori   = $this->kategoriModel->getAllAktif();
        $daftarMenu = $this->menuModel->getMenuTersedia($idKategori);

        $this->view('pembeli/menu', [
            'mejaAktif'        => $_SESSION['meja_aktif'],
            'kategori'         => $kategori,
            'kategoriTerpilih' => $idKategori,
            'daftarMenu'       => $daftarMenu,
            'pesananSaya'      => $_SESSION['pesanan_saya'] ?? [],
            'error'            => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    /**
     * Endpoint JSON untuk validasi real-time stok & ketersediaan item di keranjang (SD-02).
     */
    public function cekKetersediaanItem(): void
    {
        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $rawIdMenu = $input['id_menu'] ?? null;
        $rawQty    = array_key_exists('qty', $input)
            ? $input['qty']
            : (array_key_exists('jumlah', $input) ? $input['jumlah'] : 1);

        $idMenu = is_bool($rawIdMenu) ? false : filter_var($rawIdMenu, FILTER_VALIDATE_INT);
        $qty    = is_bool($rawQty) ? false : filter_var($rawQty, FILTER_VALIDATE_INT);

        if ($idMenu === false || $idMenu <= 0) {
            $this->json([
                'success' => false,
                'message' => 'ID menu tidak valid.',
            ], 400);
        }

        if ($qty === false || $qty < 1) {
            $this->json([
                'success' => false,
                'message' => 'Jumlah pesanan harus berupa bilangan bulat minimal 1.',
            ], 400);
        }

        $statusStok = $this->menuModel->cekStokStatus($idMenu);
        if ($statusStok === null) {
            $this->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan.',
            ], 404);
        }

        $tersedia = $this->menuModel->cekKetersediaan($idMenu, $qty);
        if (!$tersedia) {
            $this->json([
                'success' => false,
                'message' => "Menu '{$statusStok['nama_menu']}' habis atau stok tidak mencukupi.",
                'data'    => $statusStok,
            ], 400);
        }

        $subtotal = round((float) $statusStok['harga'] * $qty, 2);
        $this->json([
            'success'  => true,
            'message'  => 'Menu tersedia.',
            'data'     => $statusStok,
            'qty'      => $qty,
            'subtotal' => $subtotal,
        ]);
    }
}