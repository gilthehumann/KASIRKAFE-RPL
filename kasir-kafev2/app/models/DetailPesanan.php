<?php

declare(strict_types=1);

class DetailPesanan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function hitungSubtotal(float $hargaSatuan, int $jumlah): float
    {
        return round($hargaSatuan * max(0, $jumlah), 2);
    }

    public function simpanBatch(int $idPesanan, array $items): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO detail_pesanan (
                id_pesanan, id_menu, nama_menu_snapshot,
                harga_satuan_snapshot, jumlah, subtotal
             ) VALUES (
                :id_pesanan, :id_menu, :nama_menu_snapshot,
                :harga_satuan_snapshot, :jumlah, :subtotal
             )'
        );

        foreach ($items as $item) {
            $stmt->execute([
                'id_pesanan'            => $idPesanan,
                'id_menu'               => (int) $item['id_menu'],
                'nama_menu_snapshot'    => (string) $item['nama_menu_snapshot'],
                'harga_satuan_snapshot' => (float) $item['harga_satuan_snapshot'],
                'jumlah'                => (int) $item['jumlah'],
                'subtotal'              => (float) $item['subtotal'],
            ]);
        }
    }

    public function getByPesananId(int $idPesanan): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_detail, id_pesanan, id_menu, nama_menu_snapshot,
                    harga_satuan_snapshot, jumlah, subtotal
             FROM detail_pesanan
             WHERE id_pesanan = :id_pesanan
             ORDER BY id_detail ASC'
        );
        $stmt->execute(['id_pesanan' => $idPesanan]);

        return $stmt->fetchAll();
    }
}