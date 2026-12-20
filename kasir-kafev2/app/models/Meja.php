<?php

declare(strict_types=1);

class Meja
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getMejaByKode(string $kodeOrToken): ?array
    {
        $clean = trim($kodeOrToken);
        if ($clean === '') {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT id_meja, kode_meja, nomor_meja, qr_token, status_aktif
             FROM meja
             WHERE (kode_meja = :kode OR qr_token = :token) AND status_aktif = 1
             LIMIT 1'
        );
        $stmt->execute([
            'kode'  => $clean,
            'token' => $clean,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findById(int $idMeja): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_meja, kode_meja, nomor_meja, qr_token, status_aktif
             FROM meja
             WHERE id_meja = :id_meja
             LIMIT 1'
        );
        $stmt->execute(['id_meja' => $idMeja]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function validasiKode(string $kode): bool
    {
        return $this->getMejaByKode($kode) !== null;
    }

    public function getAllAktif(): array
    {
        $stmt = $this->db->query(
            'SELECT id_meja, kode_meja, nomor_meja, qr_token, status_aktif
             FROM meja
             WHERE status_aktif = 1
             ORDER BY nomor_meja ASC'
        );

        return $stmt->fetchAll();
    }
}