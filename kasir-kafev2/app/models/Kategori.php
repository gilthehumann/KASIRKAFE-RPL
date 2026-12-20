<?php

declare(strict_types=1);

class Kategori
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllAktif(): array
    {
        $stmt = $this->db->query(
            'SELECT id_kategori, nama_kategori, status_aktif
             FROM kategori
             WHERE status_aktif = 1
             ORDER BY id_kategori ASC'
        );

        return $stmt->fetchAll();
    }

    public function findById(int $idKategori): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_kategori, nama_kategori, status_aktif
             FROM kategori
             WHERE id_kategori = :id_kategori
             LIMIT 1'
        );
        $stmt->execute(['id_kategori' => $idKategori]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}