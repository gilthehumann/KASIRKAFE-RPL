<?php

declare(strict_types=1);

class Pembayaran
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function buatTagihanQRIS(int $idPesanan, float $nominal, ?string $referensiQris = null): int
    {
        $ref = $referensiQris ?? ('QRIS-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3))));
        $expiryMinutes = defined('QRIS_EXPIRY_MINUTES') ? (int) QRIS_EXPIRY_MINUTES : 15;
        $waktuKedaluwarsa = date('Y-m-d H:i:s', strtotime("+{$expiryMinutes} minutes"));

        $stmt = $this->db->prepare(
            "INSERT INTO pembayaran (
                id_pesanan, metode, referensi_qris, nominal,
                status_pembayaran, waktu_kedaluwarsa
             ) VALUES (
                :id_pesanan, 'QRIS', :referensi_qris, :nominal,
                'MENUNGGU_PEMBAYARAN', :waktu_kedaluwarsa
             )"
        );
        $stmt->execute([
            'id_pesanan'        => $idPesanan,
            'referensi_qris'    => $ref,
            'nominal'           => $nominal,
            'waktu_kedaluwarsa' => $waktuKedaluwarsa,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByPesananId(int $idPesanan): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM pembayaran WHERE id_pesanan = :id_pesanan LIMIT 1'
        );
        $stmt->execute(['id_pesanan' => $idPesanan]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByReferensi(string $referensiQris): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM pembayaran WHERE referensi_qris = :referensi_qris LIMIT 1'
        );
        $stmt->execute(['referensi_qris' => trim($referensiQris)]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function konfirmasiBerhasil(int $idPembayaran, string $refId, string $waktuBayar): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE pembayaran
             SET status_pembayaran = 'BERHASIL',
                 referensi_qris = :referensi_qris,
                 waktu_bayar = :waktu_bayar
             WHERE id_pembayaran = :id_pembayaran"
        );

        return $stmt->execute([
            'referensi_qris' => $refId,
            'waktu_bayar'    => $waktuBayar,
            'id_pembayaran'  => $idPembayaran,
        ]);
    }

    public function tandaiGagalAtauKedaluwarsa(int $idPembayaran, string $status): bool
    {
        $statusValid = in_array($status, ['GAGAL', 'KEDALUWARSA'], true) ? $status : 'GAGAL';

        $stmt = $this->db->prepare(
            'UPDATE pembayaran
             SET status_pembayaran = :status_pembayaran
             WHERE id_pembayaran = :id_pembayaran'
        );

        return $stmt->execute([
            'status_pembayaran' => $statusValid,
            'id_pembayaran'     => $idPembayaran,
        ]);
    }

    /**
     * Membuat ulang tagihan QRIS jika tagihan sebelumnya gagal atau kedaluwarsa (AD-04).
     */
    public function resetTagihanUlang(int $idPembayaran): string
    {
        $refBaru = 'QRIS-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $expiryMinutes = defined('QRIS_EXPIRY_MINUTES') ? (int) QRIS_EXPIRY_MINUTES : 15;
        $waktuKedaluwarsa = date('Y-m-d H:i:s', strtotime("+{$expiryMinutes} minutes"));

        $stmt = $this->db->prepare(
            "UPDATE pembayaran
             SET referensi_qris = :referensi_qris,
                 status_pembayaran = 'MENUNGGU_PEMBAYARAN',
                 waktu_bayar = NULL,
                 waktu_kedaluwarsa = :waktu_kedaluwarsa
             WHERE id_pembayaran = :id_pembayaran"
        );
        $stmt->execute([
            'referensi_qris'    => $refBaru,
            'waktu_kedaluwarsa' => $waktuKedaluwarsa,
            'id_pembayaran'     => $idPembayaran,
        ]);

        return $refBaru;
    }
}