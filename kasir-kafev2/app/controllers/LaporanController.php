<?php

declare(strict_types=1);

class LaporanController extends Controller
{
    private Pesanan $pesananModel;

    public function __construct()
    {
        $this->pesananModel = new Pesanan();
    }

    /**
     * Menghitung rentang tanggal berdasarkan pilihan periode laporan (AD-09).
     */
    private function resolveRentangTanggal(string $periode, string $tglMulaiInput, string $tglAkhirInput): array
    {
        $hariIni = date('Y-m-d');

        switch ($periode) {
            case 'mingguan':
                return [date('Y-m-d', strtotime('-6 days')), $hariIni, 'Mingguan (7 Hari Terakhir)'];
            case 'bulanan':
                return [date('Y-m-01'), date('Y-m-t'), 'Bulanan (' . date('F Y') . ')'];
            case 'tahunan':
                return [date('Y-01-01'), date('Y-12-31'), 'Tahunan (' . date('Y') . ')'];
            case 'custom':
                $mulai = $tglMulaiInput !== '' ? $tglMulaiInput : $hariIni;
                $akhir = $tglAkhirInput !== '' ? $tglAkhirInput : $mulai;
                if ($mulai > $akhir) {
                    [$mulai, $akhir] = [$akhir, $mulai];
                }
                return [$mulai, $akhir, "Rentang {$mulai} s/d {$akhir}"];
            case 'harian':
            default:
                $tanggal = $tglMulaiInput !== '' ? $tglMulaiInput : $hariIni;
                return [$tanggal, $tanggal, "Harian ({$tanggal})"];
        }
    }

    /**
     * Menampilkan halaman laporan penjualan & pemisahan transaksi batal (SD-09).
     */
    public function generateLaporan(): void
    {
        $user = $this->requireRole(['PEMILIK']);

        $periode       = trim((string) ($_GET['periode'] ?? 'harian'));
        $tglMulaiInput = trim((string) ($_GET['tgl_mulai'] ?? ''));
        $tglAkhirInput = trim((string) ($_GET['tgl_akhir'] ?? ''));

        [$tglMulai, $tglAkhir, $labelPeriode] = $this->resolveRentangTanggal($periode, $tglMulaiInput, $tglAkhirInput);
        $dataLaporan = $this->pesananModel->getTransaksiSuksesDanBatal($tglMulai, $tglAkhir);

        $this->view('pemilik/laporan', [
            'user'         => $user,
            'periode'      => $periode,
            'tglMulai'     => $tglMulai,
            'tglAkhir'     => $tglAkhir,
            'labelPeriode' => $labelPeriode,
            'ringkasan'    => $dataLaporan['ringkasan'],
            'transaksi'    => $dataLaporan['transaksi'],
            'rincianItem'  => $dataLaporan['rincian_item'],
        ]);
    }

    /**
     * Mengekspor laporan aktif ke berkas Excel (.xls) atau PDF (.pdf) (AD-10 & SD-10).
     */
    public function eksporLaporan(): void
    {
        $this->requireRole(['PEMILIK']);

        $format        = strtolower(trim((string) ($_GET['format'] ?? 'excel')));
        $periode       = trim((string) ($_GET['periode'] ?? 'harian'));
        $tglMulaiInput = trim((string) ($_GET['tgl_mulai'] ?? ''));
        $tglAkhirInput = trim((string) ($_GET['tgl_akhir'] ?? ''));

        [$tglMulai, $tglAkhir, $labelPeriode] = $this->resolveRentangTanggal($periode, $tglMulaiInput, $tglAkhirInput);
        $dataLaporan = $this->pesananModel->getTransaksiSuksesDanBatal($tglMulai, $tglAkhir);

        if ($format === 'pdf') {
            $this->downloadPdf($labelPeriode, $tglMulai, $tglAkhir, $dataLaporan);
            return;
        }

        $this->downloadExcel($labelPeriode, $tglMulai, $tglAkhir, $dataLaporan);
    }

    private function downloadExcel(string $labelPeriode, string $tglMulai, string $tglAkhir, array $data): void
    {
        $filename = "Laporan_Kafe_{$tglMulai}_sd_{$tglAkhir}.xls";
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Pragma: no-cache');
        header('Expires: 0');

        $ringkasan = $data['ringkasan'];
        echo '<meta charset="utf-8">';
        echo '<h3>LAPORAN PENJUALAN KAFE</h3>';
        echo '<p>Periode: ' . htmlspecialchars($labelPeriode) . '</p>';

        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<tr><th>Pendapatan Bersih (Rp)</th><th>Transaksi Berhasil</th><th>Total Dibatalkan (Rp)</th><th>Jumlah Batal</th></tr>';
        echo '<tr>';
        echo '<td>' . number_format($ringkasan['pendapatan_bersih'], 0, ',', '.') . '</td>';
        echo '<td>' . $ringkasan['jumlah_sukses'] . '</td>';
        echo '<td>' . number_format($ringkasan['total_batal'], 0, ',', '.') . '</td>';
        echo '<td>' . $ringkasan['jumlah_batal'] . '</td>';
        echo '</tr></table><br>';

        echo '<h4>Rincian Menu Terjual</h4>';
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<tr><th>No</th><th>Nama Menu</th><th>Qty Terjual</th><th>Total Penjualan (Rp)</th></tr>';
        foreach ($data['rincian_item'] as $idx => $item) {
            echo '<tr>';
            echo '<td>' . ($idx + 1) . '</td>';
            echo '<td>' . htmlspecialchars((string) $item['nama_menu']) . '</td>';
            echo '<td>' . (int) $item['qty_terjual'] . '</td>';
            echo '<td>' . number_format((float) $item['total_penjualan'], 0, ',', '.') . '</td>';
            echo '</tr>';
        }
        echo '</table><br>';

        echo '<h4>Daftar Transaksi</h4>';
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<tr><th>Waktu Pesan</th><th>Kode Pesanan</th><th>Meja</th><th>Pemesan</th><th>Status Bayar</th><th>Status Pesanan</th><th>Total (Rp)</th></tr>';
        foreach ($data['transaksi'] as $trx) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars((string) $trx['waktu_pesan']) . '</td>';
            echo '<td>' . htmlspecialchars((string) $trx['kode_pesanan']) . '</td>';
            echo '<td>' . htmlspecialchars((string) $trx['nomor_meja']) . '</td>';
            echo '<td>' . htmlspecialchars((string) $trx['nama_pemesan']) . '</td>';
            echo '<td>' . htmlspecialchars((string) $trx['status_pembayaran']) . '</td>';
            echo '<td>' . htmlspecialchars((string) $trx['status_pesanan']) . '</td>';
            echo '<td>' . number_format((float) $trx['total_harga'], 0, ',', '.') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        exit;
    }

    /**
     * Generator dokumen PDF 1.4 standar tanpa dependensi library eksternal.
     */
    private function downloadPdf(string $labelPeriode, string $tglMulai, string $tglAkhir, array $data): void
    {
        $ringkasan = $data['ringkasan'];
        $lines = [
            ['B', 14, 'LAPORAN PENJUALAN KAFE'],
            ['R', 10, 'Periode: ' . $labelPeriode],
            ['R', 9,  'Dicetak pada: ' . date('Y-m-d H:i:s') . ' WIB'],
            ['R', 10, str_repeat('-', 92)],
            ['B', 10, 'RINGKASAN KEUANGAN'],
            ['R', 10, sprintf(
                'Pendapatan Bersih: Rp %s (%d transaksi) | Batal: Rp %s (%d transaksi)',
                number_format($ringkasan['pendapatan_bersih'], 0, ',', '.'),
                $ringkasan['jumlah_sukses'],
                number_format($ringkasan['total_batal'], 0, ',', '.'),
                $ringkasan['jumlah_batal']
            )],
            ['R', 10, str_repeat('-', 92)],
            ['B', 10, 'RINCIAN MENU TERJUAL'],
        ];

        if (empty($data['rincian_item'])) {
            $lines[] = ['R', 9, 'Tidak ada item terjual pada periode ini.'];
        } else {
            foreach ($data['rincian_item'] as $idx => $item) {
                $lines[] = ['R', 9, sprintf(
                    '%d. %-38s | Qty: %-5d | Subtotal: Rp %s',
                    $idx + 1,
                    mb_strimwidth((string) $item['nama_menu'], 0, 38, '..'),
                    (int) $item['qty_terjual'],
                    number_format((float) $item['total_penjualan'], 0, ',', '.')
                )];
            }
        }

        $lines[] = ['R', 10, str_repeat('-', 92)];
        $lines[] = ['B', 10, 'DAFTAR TRANSAKSI'];

        if (empty($data['transaksi'])) {
            $lines[] = ['R', 9, 'Tidak ada transaksi pada periode ini.'];
        } else {
            foreach ($data['transaksi'] as $trx) {
                $lines[] = ['R', 8, sprintf(
                    '%s | %-18s | %-8s | %-16s | %-11s | Rp %s',
                    substr((string) $trx['waktu_pesan'], 0, 16),
                    (string) $trx['kode_pesanan'],
                    (string) $trx['nomor_meja'],
                    mb_strimwidth((string) $trx['nama_pemesan'], 0, 16, '..'),
                    (string) $trx['status_pesanan'],
                    number_format((float) $trx['total_harga'], 0, ',', '.')
                )];
            }
        }

        $pages = array_chunk($lines, 44);
        if (empty($pages)) {
            $pages = [[['R', 10, 'Laporan Kosong']]];
        }

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $pageRefs = [];
        $objId = 5;

        foreach ($pages as $pageLines) {
            $pageObjId    = $objId++;
            $contentObjId = $objId++;
            $pageRefs[]   = "{$pageObjId} 0 R";

            $stream = "BT\n";
            $y = 800;
            foreach ($pageLines as [$weight, $size, $text]) {
                $font = $weight === 'B' ? '/F2' : '/F1';
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
                $stream .= "{$font} {$size} Tf 40 {$y} Td ({$escaped}) Tj\n";
                $stream .= "-40 -{$y} Td\n";
                $y -= ($size + 6);
            }
            $stream .= 'ET';

            $objects[$pageObjId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentObjId} 0 R >>";
            $objects[$contentObjId] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $pageRefs) . '] /Count ' . count($pageRefs) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $content) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$content}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjs  = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjs}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $totalObjs; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjs} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        $filename = "Laporan_Kafe_{$tglMulai}_sd_{$tglAkhir}.pdf";
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
}