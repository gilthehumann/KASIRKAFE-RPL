<?php

class Menu
{
    private PDO $db;

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo instanceof PDO) {
            $this->db = $pdo;
            return;
        }

        if (class_exists('Database')) {
            if (method_exists('Database', 'getInstance')) {
                $instance = Database::getInstance();
                if ($instance instanceof PDO) {
                    $this->db = $instance;
                    return;
                }
                foreach (['getConnection', 'connect', 'getPdo', 'pdo'] as $method) {
                    if (method_exists($instance, $method)) {
                        $this->db = $instance->$method();
                        return;
                    }
                }
            }

            foreach (['getConnection', 'connect', 'getPdo', 'pdo'] as $method) {
                if (method_exists('Database', $method)) {
                    $ref = new ReflectionMethod('Database', $method);
                    if ($ref->isStatic()) {
                        $this->db = Database::$method();
                        return;
                    }
                }
            }
        }

        throw new RuntimeException('Koneksi database tidak tersedia pada model Menu.');
    }

    public function getAll(): array
    {
        $sql = "SELECT m.*, k.nama_kategori
                FROM menu m
                INNER JOIN kategori k ON m.id_kategori = k.id_kategori
                WHERE m.status_aktif = 1
                ORDER BY k.nama_kategori ASC, m.nama_menu ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMenuAktif(?int $idKategori = null): array
    {
        $sql = "SELECT m.*, k.nama_kategori
                FROM menu m
                INNER JOIN kategori k ON m.id_kategori = k.id_kategori
                WHERE m.status_aktif = 1 AND k.status_aktif = 1";
        $params = [];

        if ($idKategori !== null && $idKategori > 0) {
            $sql .= " AND m.id_kategori = :id_kategori";
            $params[':id_kategori'] = $idKategori;
        }

        $sql .= " ORDER BY k.nama_kategori ASC, m.nama_menu ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMenuTersedia(?int $idKategori = null): array
    {
        return $this->getMenuAktif($idKategori);
    }

    public function getByKategori(int $idKategori): array
    {
        return $this->getMenuAktif($idKategori);
    }

    public function findById(int $idMenu): ?array
    {
        $sql = "SELECT m.*, k.nama_kategori
                FROM menu m
                INNER JOIN kategori k ON m.id_kategori = k.id_kategori
                WHERE m.id_menu = :id_menu
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_menu' => $idMenu]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getById(int $idMenu): ?array
    {
        return $this->findById($idMenu);
    }

    public function cekStokStatus(int $idMenu): ?array
    {
        $menu = $this->findById($idMenu);
        if ($menu === null || (int) $menu['status_aktif'] !== 1) {
            return null;
        }

        $menu['id_menu']              = (int) $menu['id_menu'];
        $menu['harga']                = (float) $menu['harga'];
        $menu['pakai_stok_kuantitas'] = (int) $menu['pakai_stok_kuantitas'];
        $menu['stok_kuantitas']       = (int) $menu['stok_kuantitas'];
        $menu['batas_minimum_stok']   = (int) $menu['batas_minimum_stok'];
        $menu['status_tersedia']      = (int) $menu['status_tersedia'];

        return $menu;
    }

    public function cekKetersediaan(int $idMenu, int $qty = 1): bool
    {
        $menu = $this->cekStokStatus($idMenu);
        if ($menu === null || $menu['status_tersedia'] !== 1) {
            return false;
        }

        if ($menu['pakai_stok_kuantitas'] === 1 && $menu['stok_kuantitas'] < $qty) {
            return false;
        }

        return true;
    }

    public function cekStok(int $idMenu, int $qty): array
    {
        $menu = $this->cekStokStatus($idMenu);
        if ($menu === null || $menu['status_tersedia'] !== 1) {
            return ['tersedia' => false, 'message' => 'Menu tidak tersedia.'];
        }

        if ($menu['pakai_stok_kuantitas'] === 1 && $menu['stok_kuantitas'] < $qty) {
            return [
                'tersedia' => false,
                'message'  => 'Stok ' . $menu['nama_menu'] . ' tersisa ' . $menu['stok_kuantitas'] . '.',
            ];
        }

        return ['tersedia' => true, 'menu' => $menu];
    }

    public function validasiStokDanKetersediaan(array $rawItems): array
    {
        if (empty($rawItems)) {
            return [
                'valid'  => false,
                'errors' => ['Keranjang pesanan masih kosong.'],
                'items'  => [],
                'total'  => 0.0,
            ];
        }

        $errors = [];
        $items  = [];
        $total  = 0.0;

        foreach ($rawItems as $row) {
            $idMenu = (int) ($row['id_menu'] ?? 0);
            $qty    = (int) ($row['jumlah'] ?? $row['qty'] ?? 0);

            if ($idMenu <= 0 || $qty <= 0) {
                $errors[] = 'Item pesanan tidak valid.';
                continue;
            }

            $menu = $this->cekStokStatus($idMenu);
            if ($menu === null || $menu['status_tersedia'] !== 1) {
                $nama = $menu['nama_menu'] ?? ('ID #' . $idMenu);
                $errors[] = "Menu '{$nama}' sedang tidak tersedia.";
                continue;
            }

            if ($menu['pakai_stok_kuantitas'] === 1 && $menu['stok_kuantitas'] < $qty) {
                $errors[] = "Stok '{$menu['nama_menu']}' tidak mencukupi (tersisa {$menu['stok_kuantitas']}).";
                continue;
            }

            $hargaSatuan = (float) $menu['harga'];
            $subtotal    = $hargaSatuan * $qty;
            $total      += $subtotal;

            $items[] = [
                'id_menu'               => $idMenu,
                'nama_menu'             => (string) $menu['nama_menu'],
                'nama_menu_snapshot'    => (string) $menu['nama_menu'],
                'harga'                 => $hargaSatuan,
                'harga_satuan'          => $hargaSatuan,
                'harga_satuan_snapshot' => $hargaSatuan,
                'jumlah'                => $qty,
                'qty'                   => $qty,
                'subtotal'              => $subtotal,
            ];
        }

        return [
            'valid'  => empty($errors) && !empty($items),
            'errors' => $errors,
            'items'  => $items,
            'total'  => $total,
        ];
    }

    public function kodeMenuExists(string $kodeMenu, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM menu WHERE kode_menu = :kode_menu";
        $params = [':kode_menu' => $kodeMenu];

        if ($excludeId !== null && $excludeId > 0) {
            $sql .= " AND id_menu != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO menu (
                    id_kategori,
                    kode_menu,
                    nama_menu,
                    deskripsi,
                    harga,
                    pakai_stok_kuantitas,
                    stok_kuantitas,
                    batas_minimum_stok,
                    status_tersedia,
                    status_aktif
                ) VALUES (
                    :id_kategori,
                    :kode_menu,
                    :nama_menu,
                    :deskripsi,
                    :harga,
                    :pakai_stok_kuantitas,
                    :stok_kuantitas,
                    :batas_minimum_stok,
                    :status_tersedia,
                    :status_aktif
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_kategori'          => (int) $data['id_kategori'],
            ':kode_menu'            => $data['kode_menu'],
            ':nama_menu'            => $data['nama_menu'],
            ':deskripsi'            => $data['deskripsi'] ?? null,
            ':harga'                => (float) $data['harga'],
            ':pakai_stok_kuantitas' => (int) ($data['pakai_stok_kuantitas'] ?? 1),
            ':stok_kuantitas'       => (int) ($data['stok_kuantitas'] ?? 0),
            ':batas_minimum_stok'   => (int) ($data['batas_minimum_stok'] ?? 5),
            ':status_tersedia'      => (int) ($data['status_tersedia'] ?? 1),
            ':status_aktif'         => (int) ($data['status_aktif'] ?? 1),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $idMenu, array $data): bool
    {
        $sql = "UPDATE menu SET
                    id_kategori = :id_kategori,
                    kode_menu = :kode_menu,
                    nama_menu = :nama_menu,
                    deskripsi = :deskripsi,
                    harga = :harga,
                    pakai_stok_kuantitas = :pakai_stok_kuantitas,
                    stok_kuantitas = :stok_kuantitas,
                    batas_minimum_stok = :batas_minimum_stok,
                    status_tersedia = :status_tersedia,
                    status_aktif = :status_aktif
                WHERE id_menu = :id_menu";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_menu'              => $idMenu,
            ':id_kategori'          => (int) $data['id_kategori'],
            ':kode_menu'            => $data['kode_menu'],
            ':nama_menu'            => $data['nama_menu'],
            ':deskripsi'            => $data['deskripsi'] ?? null,
            ':harga'                => (float) $data['harga'],
            ':pakai_stok_kuantitas' => (int) ($data['pakai_stok_kuantitas'] ?? 1),
            ':stok_kuantitas'       => (int) ($data['stok_kuantitas'] ?? 0),
            ':batas_minimum_stok'   => (int) ($data['batas_minimum_stok'] ?? 5),
            ':status_tersedia'      => (int) ($data['status_tersedia'] ?? 1),
            ':status_aktif'         => (int) ($data['status_aktif'] ?? 1),
        ]);
    }

    public function updateStok(int $idMenu, int $stokBaru): bool
    {
        $statusTersedia = $stokBaru > 0 ? 1 : 0;
        $sql = "UPDATE menu
                SET stok_kuantitas = :stok_kuantitas,
                    status_tersedia = CASE
                        WHEN pakai_stok_kuantitas = 1 THEN :status_tersedia
                        ELSE status_tersedia
                    END
                WHERE id_menu = :id_menu";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':stok_kuantitas'  => max(0, $stokBaru),
            ':status_tersedia' => $statusTersedia,
            ':id_menu'         => $idMenu,
        ]);
    }

    public function kurangiStok(int $idMenu, int $qty): bool
    {
        $sql = "UPDATE menu
                SET stok_kuantitas = GREATEST(0, stok_kuantitas - :qty),
                    status_tersedia = CASE
                        WHEN pakai_stok_kuantitas = 1 AND (stok_kuantitas - :qty2) <= 0 THEN 0
                        ELSE status_tersedia
                    END
                WHERE id_menu = :id_menu AND pakai_stok_kuantitas = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':qty'     => $qty,
            ':qty2'    => $qty,
            ':id_menu' => $idMenu,
        ]);
    }

    public function kembalikanStok(int $idMenu, int $qty): bool
    {
        $sql = "UPDATE menu
                SET stok_kuantitas = stok_kuantitas + :qty,
                    status_tersedia = CASE
                        WHEN pakai_stok_kuantitas = 1 AND (stok_kuantitas + :qty2) > 0 THEN 1
                        ELSE status_tersedia
                    END
                WHERE id_menu = :id_menu AND pakai_stok_kuantitas = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':qty'     => $qty,
            ':qty2'    => $qty,
            ':id_menu' => $idMenu,
        ]);
    }

    public function toggleTersedia(int $idMenu, int $statusTersedia): bool
    {
        $sql = "UPDATE menu SET status_tersedia = :status_tersedia WHERE id_menu = :id_menu";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status_tersedia' => $statusTersedia === 1 ? 1 : 0,
            ':id_menu'         => $idMenu,
        ]);
    }

    public function getStokMenipis(): array
    {
        $sql = "SELECT m.*, k.nama_kategori
                FROM menu m
                INNER JOIN kategori k ON m.id_kategori = k.id_kategori
                WHERE m.status_aktif = 1
                  AND m.pakai_stok_kuantitas = 1
                  AND m.stok_kuantitas <= m.batas_minimum_stok
                ORDER BY m.stok_kuantitas ASC, m.nama_menu ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMenuTerlaris(int $limit = 5): array
    {
        try {
            $sql = "SELECT dp.nama_menu_snapshot AS nama_menu,
                           SUM(dp.jumlah) AS total_terjual,
                           SUM(dp.subtotal) AS total_pendapatan
                    FROM detail_pesanan dp
                    INNER JOIN pesanan p ON dp.id_pesanan = p.id_pesanan
                    LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
                    WHERE pb.status_pembayaran = 'BERHASIL'
                      AND p.status_pesanan != 'DIBATALKAN'
                    GROUP BY dp.nama_menu_snapshot
                    ORDER BY total_terjual DESC, total_pendapatan DESC
                    LIMIT :limit_rows";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    public function getAllKategori(): array
    {
        $sql = "SELECT * FROM kategori WHERE status_aktif = 1 ORDER BY nama_kategori ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function catatLog(
        int $idMenu,
        array $user,
        string $jenisPerubahan,
        string $nilaiSebelum,
        string $nilaiSesudah
    ): void {
        try {
            $colsStmt = $this->db->query("SHOW COLUMNS FROM log_menu_stok");
            $columns = $colsStmt->fetchAll(PDO::FETCH_COLUMN);

            $data = [
                'id_menu'          => $idMenu,
                'diubah_oleh_akun' => (int) ($user['id_akun'] ?? 0),
                'id_akun'          => (int) ($user['id_akun'] ?? 0),
                'aktor_username'   => (string) ($user['username'] ?? 'system'),
                'aktor_role'       => (string) ($user['role'] ?? 'KASIR'),
                'jenis_perubahan'  => $jenisPerubahan,
                'nilai_sebelum'    => $nilaiSebelum,
                'nilai_sesudah'    => $nilaiSesudah,
            ];

            $filtered = array_intersect_key($data, array_flip($columns));
            if (empty($filtered)) {
                return;
            }

            $fields = array_keys($filtered);
            $placeholders = array_map(static fn(string $col): string => ':' . $col, $fields);

            $sql = sprintf(
                "INSERT INTO log_menu_stok (%s) VALUES (%s)",
                implode(', ', $fields),
                implode(', ', $placeholders)
            );

            $params = [];
            foreach ($filtered as $col => $val) {
                $params[':' . $col] = $val;
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
        } catch (Throwable $e) {
            // Tetap lanjutkan proses utama jika tabel log berbeda struktur
        }
    }

    public function getRiwayatLog(int $limit = 20): array
    {
        try {
            $sql = "SELECT l.*,
                           COALESCE(m.nama_menu, '-') AS nama_menu,
                           COALESCE(a.username, 'Sistem') AS aktor_username,
                           COALESCE(a.role, '-') AS aktor_role
                    FROM log_menu_stok l
                    LEFT JOIN menu m ON l.id_menu = m.id_menu
                    LEFT JOIN akun_internal a ON l.diubah_oleh_akun = a.id_akun
                    ORDER BY l.waktu_perubahan DESC
                    LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }
}
