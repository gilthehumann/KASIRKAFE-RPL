<?php

declare(strict_types=1);

class DashboardController extends Controller
{
    private Pesanan $pesananModel;
    private Menu $menuModel;

    public function __construct()
    {
        $this->pesananModel = new Pesanan();
        $this->menuModel    = new Menu();
    }

    /**
     * Menampilkan ringkasan operasional dan keuangan harian bagi Pemilik (SD-07).
     */
    public function getRingkasanHariIni(): void
    {
        $user = $this->requireRole(['PEMILIK']);

        $rekapHariIni = $this->pesananModel->getPendapatanDanJumlahSuksesHariIni();
        $menuTerlaris = $this->menuModel->getMenuTerlaris(5);
        $stokMenipis  = $this->menuModel->getStokMenipis();

        $this->view('pemilik/dashboard', [
            'user'         => $user,
            'rekapHariIni' => $rekapHariIni,
            'menuTerlaris' => $menuTerlaris,
            'stokMenipis'  => $stokMenipis,
        ]);
    }
}