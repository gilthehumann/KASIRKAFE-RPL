<?php

declare(strict_types=1);

class Pesanan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function generateKodePesanan(): string
    {
        $tanggal = date('Ymd');
        do {
            $acak = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $kode = "ORD-{$tanggal}-{$acak}";

            $stmt = $this->db->prepare('SELECT COUNT(*) FROM pesanan WHERE kode_pesanan = :kode');
            $stmt->execute(['kode' => $kode]);
            $exists = (int) $stmt->fetchColumn() > 0;
        } while ($exists);

        return $kode;
    }

    public function buatPesananBaru(
        string $kodePesanan,
        int $idMeja,
        string $namaPemesan,
        float $totalHarga,
        string $statusPesanan = 'MENUNGGU_PEMBAYARAN'
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO pesanan (kode_pesanan, id_meja, nama_pemesan, total_harga, status_pesanan, waktu_pesan)
             VALUES (:kode_pesanan, :id_meja, :nama_pemesan, :total_harga, :status_pesanan, NOW())'
        );
        $stmt->execute([
            'kode_pesanan'   => $kodePesanan,
            'id_meja'        => $idMeja,
            'nama_pemesan'   => trim($namaPemesan),
            'total_harga'    => $totalHarga,
            'status_pesanan' => $statusPesanan,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByKode(string $kodePesanan): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*,
                    m.kode_meja, m.nomor_meja,
                    pb.id_pembayaran, pb.metode, pb.referensi_qris,
                    pb.nominal AS nominal_bayar, pb.status_pembayaran,
                    pb.waktu_bayar, pb.waktu_kedaluwarsa
             FROM pesanan p
             INNER JOIN meja m ON p.id_meja = m.id_meja
             LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE p.kode_pesanan = :kode_pesanan
             LIMIT 1'
        );
        $stmt->execute(['kode_pesanan' => trim($kodePesanan)]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findById(int $idPesanan): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*,
                    m.kode_meja, m.nomor_meja,
                    pb.id_pembayaran, pb.metode, pb.referensi_qris,
                    pb.nominal AS nominal_bayar, pb.status_pembayaran,
                    pb.waktu_bayar, pb.waktu_kedaluwarsa
             FROM pesanan p
             INNER JOIN meja m ON p.id_meja = m.id_meja
             LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE p.id_pesanan = :id_pesanan
             LIMIT 1'
        );
        $stmt->execute(['id_pesanan' => $idPesanan]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Mengambil pesanan yang sudah terbayar (BERHASIL) dan sedang aktif diproses kasir (SD-13).
     */
    public function getPesananByStatusBayar(string $statusBayar = 'BERHASIL'): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*,
                    m.kode_meja, m.nomor_meja,
                    pb.status_pembayaran, pb.waktu_bayar, pb.referensi_qris
             FROM pesanan p
             INNER JOIN meja m ON p.id_meja = m.id_meja
             INNER JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE pb.status_pembayaran = :status_bayar
               AND p.status_pesanan IN ('MENUNGGU_DIPROSES', 'DIPROSES', 'SIAP')
             ORDER BY
               FIELD(p.status_pesanan, 'MENUNGGU_DIPROSES', 'DIPROSES', 'SIAP'),
               p.waktu_pesan ASC"
        );
        $stmt->execute(['status_bayar' => $statusBayar]);

        return $stmt->fetchAll();
    }

public function updateStatus(
        string $kodePesanan,
        string $statusBaru,
        ?string $catatanBatal = null,
        ?string $statusSebelumnya = null
    ): bool {
        $waktuSelesaiClause = $statusBaru === 'SELESAI' ? ', waktu_selesai = NOW()' : '';
        $catatanClause      = $statusBaru === 'DIBATALKAN' ? ', catatan_batal = :catatan_batal' : '';
        $guardClause        = $statusSebelumnya !== null ? ' AND status_pesanan = :status_sebelumnya' : '';

        $sql = "UPDATE pesanan
                SET status_pesanan = :status_baru
                    {$waktuSelesaiClause}
                    {$catatanClause}
                WHERE kode_pesanan = :kode_pesanan
                    {$guardClause}";

        $params = [
            'status_baru'  => $statusBaru,
            'kode_pesanan' => $kodePesanan,
        ];

        if ($statusBaru === 'DIBATALKAN') {
            $params['catatan_batal'] = $catatanBatal;
        }
        if ($statusSebelumnya !== null) {
            $params['status_sebelumnya'] = $statusSebelumnya;
        }

        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute($params);

        if ($statusSebelumnya !== null) {
            return $ok && $stmt->rowCount() > 0;
        }

        return $ok;
    }

    /**
     * Riwayat transaksi untuk Kasir & Pemilik dengan filter kata kunci & tanggal (SD-11).
     */
    public function getDaftarTransaksi(array $filter = []): array
    {
        $sql = 'SELECT p.*,
                       m.kode_meja, m.nomor_meja,
                       pb.metode, pb.referensi_qris, pb.status_pembayaran, pb.waktu_bayar
                FROM pesanan p
                INNER JOIN meja m ON p.id_meja = m.id_meja
                LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
                WHERE 1=1';
        $params = [];

        if (!empty($filter['keyword'])) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], trim((string) $filter['keyword']));
            $kw = '%' . $escaped . '%';
            $sql .= ' AND (p.kode_pesanan LIKE :kw_kode OR p.nama_pemesan LIKE :kw_nama OR m.nomor_meja LIKE :kw_meja)';
            $params['kw_kode'] = $kw;
            $params['kw_nama'] = $kw;
            $params['kw_meja'] = $kw;
        }

        if (!empty($filter['tanggal'])) {
            $sql .= ' AND DATE(p.waktu_pesan) = :tanggal';
            $params['tanggal'] = $filter['tanggal'];
        }

        if (!empty($filter['status_pesanan'])) {
            $sql .= ' AND p.status_pesanan = :status_pesanan';
            $params['status_pesanan'] = $filter['status_pesanan'];
        }

        if (!empty($filter['status_pembayaran'])) {
            $sql .= ' AND pb.status_pembayaran = :status_pembayaran';
            $params['status_pembayaran'] = $filter['status_pembayaran'];
        }

        $sql .= ' ORDER BY p.waktu_pesan DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Ringkasan operasional & pendapatan hari ini untuk Dashboard Pemilik (SD-07).
     */
    public function getPendapatanDanJumlahSuksesHariIni(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COALESCE(SUM(CASE WHEN pb.status_pembayaran = 'BERHASIL' AND p.status_pesanan != 'DIBATALKAN' THEN p.total_harga ELSE 0 END), 0) AS pendapatan_hari_ini,
                COUNT(CASE WHEN pb.status_pembayaran = 'BERHASIL' AND p.status_pesanan != 'DIBATALKAN' THEN 1 END) AS transaksi_sukses_hari_ini,
                COUNT(CASE WHEN pb.status_pembayaran = 'BERHASIL' AND p.status_pesanan IN ('MENUNGGU_DIPROSES', 'DIPROSES', 'SIAP') THEN 1 END) AS pesanan_aktif_antrean,
                COUNT(CASE WHEN p.status_pesanan = 'DIBATALKAN' THEN 1 END) AS pesanan_batal_hari_ini
             FROM pesanan p
             LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE DATE(p.waktu_pesan) = CURDATE()"
        );

        $row = $stmt->fetch();

        return [
            'pendapatan_hari_ini'       => (float) ($row['pendapatan_hari_ini'] ?? 0),
            'transaksi_sukses_hari_ini' => (int) ($row['transaksi_sukses_hari_ini'] ?? 0),
            'pesanan_aktif_antrean'     => (int) ($row['pesanan_aktif_antrean'] ?? 0),
            'pesanan_batal_hari_ini'    => (int) ($row['pesanan_batal_hari_ini'] ?? 0),
        ];
    }

    /**
     * Data laporan periodik Pemilik: memisahkan transaksi berhasil dan batal/refund (AD-09 & SD-09).
     */
    public function getTransaksiSuksesDanBatal(string $tglMulai, string $tglAkhir): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*,
                    m.nomor_meja,
                    pb.metode, pb.referensi_qris, pb.status_pembayaran, pb.waktu_bayar
             FROM pesanan p
             INNER JOIN meja m ON p.id_meja = m.id_meja
             INNER JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE DATE(p.waktu_pesan) BETWEEN :tgl_mulai AND :tgl_akhir
               AND (pb.status_pembayaran = 'BERHASIL' OR p.status_pesanan = 'DIBATALKAN')
             ORDER BY p.waktu_pesan DESC"
        );
        $stmt->execute([
            'tgl_mulai' => $tglMulai,
            'tgl_akhir' => $tglAkhir,
        ]);
        $transaksi = $stmt->fetchAll();

        $pendapatanKotor = 0.0;
        $totalBatal      = 0.0;
        $jumlahSukses    = 0;
        $jumlahBatal     = 0;

        foreach ($transaksi as $trx) {
            $nominal = (float) $trx['total_harga'];
            if ($trx['status_pesanan'] === 'DIBATALKAN') {
                $totalBatal += $nominal;
                $jumlahBatal++;
            } elseif ($trx['status_pembayaran'] === 'BERHASIL') {
                $pendapatanKotor += $nominal;
                $jumlahSukses++;
            }
        }

        $stmtItem = $this->db->prepare(
            "SELECT dp.nama_menu_snapshot AS nama_menu,
                    SUM(dp.jumlah) AS qty_terjual,
                    SUM(dp.subtotal) AS total_penjualan
             FROM detail_pesanan dp
             INNER JOIN pesanan p ON dp.id_pesanan = p.id_pesanan
             INNER JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
             WHERE DATE(p.waktu_pesan) BETWEEN :item_tgl_mulai AND :item_tgl_akhir
               AND pb.status_pembayaran = 'BERHASIL'
               AND p.status_pesanan != 'DIBATALKAN'
             GROUP BY dp.nama_menu_snapshot
             ORDER BY qty_terjual DESC"
        );
        $stmtItem->execute([
            'item_tgl_mulai' => $tglMulai,
            'item_tgl_akhir' => $tglAkhir,
        ]);
        $rincianItem = $stmtItem->fetchAll();

        return [
            'ringkasan' => [
                'pendapatan_bersih' => $pendapatanKotor,
                'total_batal'       => $totalBatal,
                'jumlah_sukses'     => $jumlahSukses,
                'jumlah_batal'      => $jumlahBatal,
            ],
            'transaksi'    => $transaksi,
            'rincian_item' => $rincianItem,
        ];
    }
}
