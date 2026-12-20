<?php

declare(strict_types=1);

class LogMenuStok
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function catatPerubahan(
        int $idMenu,
        int $diubahOlehAkun,
        string $jenisPerubahan,
        ?string $nilaiSebelum,
        ?string $nilaiSesudah
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO log_menu_stok (
                id_menu, diubah_oleh_akun, jenis_perubahan,
                nilai_sebelum, nilai_sesudah, waktu_perubahan
             ) VALUES (
                :id_menu, :diubah_oleh_akun, :jenis_perubahan,
                :nilai_sebelum, :nilai_sesudah, NOW()
             )'
        );

        return $stmt->execute([
            'id_menu'          => $idMenu,
            'diubah_oleh_akun' => $diubahOlehAkun,
            'jenis_perubahan'  => $jenisPerubahan,
            'nilai_sebelum'    => $nilaiSebelum,
            'nilai_sesudah'    => $nilaiSesudah,
        ]);
    }

    public function getRecentLogs(int $limit = 30): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, m.kode_menu, m.nama_menu, a.username AS aktor_username, a.role AS aktor_role
             FROM log_menu_stok l
             INNER JOIN menu m ON l.id_menu = m.id_menu
             INNER JOIN akun_internal a ON l.diubah_oleh_akun = a.id_akun
             ORDER BY l.waktu_perubahan DESC, l.id_log DESC
             LIMIT :limit_rows'
        );
        $stmt->bindValue(':limit_rows', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}