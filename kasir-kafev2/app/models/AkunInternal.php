<?php

declare(strict_types=1);

class AkunInternal
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $idAkun): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_akun, username, email, role, status_aktif, created_at
             FROM akun_internal
             WHERE id_akun = :id_akun
             LIMIT 1'
        );
        $stmt->execute(['id_akun' => $idAkun]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function getAkunByIdentifier(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_akun, username, email, password_hash, role, status_aktif, created_at
             FROM akun_internal
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $stmt->execute([
            'username' => trim($identifier),
            'email'    => trim($identifier),
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function verifikasiKredensial(string $password, array $akun): bool
    {
        if ((int) ($akun['status_aktif'] ?? 0) !== 1) {
            return false;
        }

        return password_verify($password, (string) ($akun['password_hash'] ?? ''));
    }

    public function cekHakAkses(array $akun, string $roleTarget): bool
    {
        return ($akun['role'] ?? '') === $roleTarget && (int) ($akun['status_aktif'] ?? 0) === 1;
    }

    public function getAllKasir(): array
    {
        $stmt = $this->db->query(
            "SELECT id_akun, username, email, role, status_aktif, created_at
             FROM akun_internal
             WHERE role = 'KASIR'
             ORDER BY created_at DESC"
        );

        return $stmt->fetchAll();
    }

    public function isIdentifierExists(string $username, string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM akun_internal
                 WHERE (username = :username OR email = :email) AND id_akun != :exclude_id'
            );
            $stmt->execute([
                'username'   => $username,
                'email'      => $email,
                'exclude_id' => $excludeId,
            ]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM akun_internal
                 WHERE username = :username OR email = :email'
            );
            $stmt->execute([
                'username' => $username,
                'email'    => $email,
            ]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    public function simpanAtauUpdateKasir(array $data): bool
    {
        $idAkun   = !empty($data['id_akun']) ? (int) $data['id_akun'] : null;
        $username = trim((string) $data['username']);
        $email    = trim((string) $data['email']);
        $aktif    = isset($data['status_aktif']) ? (int) $data['status_aktif'] : 1;

        if ($idAkun === null) {
            $hash = password_hash((string) $data['password'], PASSWORD_BCRYPT);
            $stmt = $this->db->prepare(
                "INSERT INTO akun_internal (username, email, password_hash, role, status_aktif)
                 VALUES (:username, :email, :password_hash, 'KASIR', :status_aktif)"
            );
            return $stmt->execute([
                'username'      => $username,
                'email'         => $email,
                'password_hash' => $hash,
                'status_aktif'  => $aktif,
            ]);
        }

        if (!empty($data['password'])) {
            $hash = password_hash((string) $data['password'], PASSWORD_BCRYPT);
            $stmt = $this->db->prepare(
                "UPDATE akun_internal
                 SET username = :username, email = :email, password_hash = :password_hash, status_aktif = :status_aktif
                 WHERE id_akun = :id_akun AND role = 'KASIR'"
            );
            return $stmt->execute([
                'username'      => $username,
                'email'         => $email,
                'password_hash' => $hash,
                'status_aktif'  => $aktif,
                'id_akun'       => $idAkun,
            ]);
        }

        $stmt = $this->db->prepare(
            "UPDATE akun_internal
             SET username = :username, email = :email, status_aktif = :status_aktif
             WHERE id_akun = :id_akun AND role = 'KASIR'"
        );
        return $stmt->execute([
            'username'     => $username,
            'email'        => $email,
            'status_aktif' => $aktif,
            'id_akun'      => $idAkun,
        ]);
    }

    public function ubahStatusAktif(int $idAkun, bool $aktif): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE akun_internal
             SET status_aktif = :status_aktif
             WHERE id_akun = :id_akun AND role = 'KASIR'"
        );
        return $stmt->execute([
            'status_aktif' => $aktif ? 1 : 0,
            'id_akun'      => $idAkun,
        ]);
    }
}