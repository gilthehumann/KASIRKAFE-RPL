<?php

declare(strict_types=1);

class RiwayatStatusPesanan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function catatPerubahanStatus(
        int $idPesanan,
        ?string $statusSebelumnya,
        string $statusBaru,
        ?int $diubahOlehAkun = null,
        ?string $keterangan = null
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO riwayat_status_pesanan (
                id_pesanan, status_sebelumnya, status_baru,
                diubah_oleh_akun, waktu_perubahan, keterangan
             ) VALUES (
                :id_pesanan, :status_sebelumnya, :status_baru,
                :diubah_oleh_akun, NOW(), :keterangan
             )'
        );

        return $stmt->execute([
            'id_pesanan'        => $idPesanan,
            'status_sebelumnya' => $statusSebelumnya,
            'status_baru'       => $statusBaru,
            'diubah_oleh_akun'  => $diubahOlehAkun,
            'keterangan'        => $keterangan,
        ]);
    }

    public function getByPesananId(int $idPesanan): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, a.username AS aktor_username, a.role AS aktor_role
             FROM riwayat_status_pesanan r
             LEFT JOIN akun_internal a ON r.diubah_oleh_akun = a.id_akun
             WHERE r.id_pesanan = :id_pesanan
             ORDER BY r.waktu_perubahan ASC, r.id_riwayat_status ASC'
        );
        $stmt->execute(['id_pesanan' => $idPesanan]);

        return $stmt->fetchAll();
    }
}