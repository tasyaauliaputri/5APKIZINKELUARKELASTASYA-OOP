<?php

namespace App\Models;

use mysqli;

class User
{
    private mysqli $db;
    private string $table = "user";

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL SEMUA USER
    |--------------------------------------------------------------------------
    */

    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY iduser DESC";
        $result = $this->db->query($sql);

        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL USER BERDASARKAN ID
    |--------------------------------------------------------------------------
    */

    public function getById(int $iduser): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE iduser = ?";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $iduser);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL USER BERDASARKAN USERNAME
    |--------------------------------------------------------------------------
    */

    public function getByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = ?";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | CEK LOGIN
    |--------------------------------------------------------------------------
    */

    public function cekLogin(string $username, string $password): ?array
    {
        $user = $this->getByUsername($username);

        if (!$user) {
            return null;
        }

        $passwordDatabase = (string) ($user['password'] ?? '');

        if (password_verify($password, $passwordDatabase)) {
            return $user;
        }

        // Mendukung akun lama yang password-nya belum di-hash.
        if (hash_equals($passwordDatabase, $password)) {
            $passwordBaru = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            if (!$this->updatePassword(
                (int) $user['iduser'],
                $passwordBaru
            )) {
                return null;
            }

            $user['password'] = $passwordBaru;

            return $user;
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH USER
    |--------------------------------------------------------------------------
    */

    public function create(array $data): bool
    {
        $nama = trim($data['nama'] ?? '');
        $username = trim($data['username'] ?? '');
        $password = (string) ($data['password'] ?? '');
        $role = trim($data['role'] ?? '');
        $nohp = trim($data['nohp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');
        $foto = trim($data['foto'] ?? '');

        if (
            $nama === '' ||
            $username === '' ||
            $password === '' ||
            $role === ''
        ) {
            return false;
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO {$this->table}
                (nama, username, password, role, nohp, alamat, foto)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssss",
            $nama,
            $username,
            $passwordHash,
            $role,
            $nohp,
            $alamat,
            $foto
        );

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA USER
    |--------------------------------------------------------------------------
    */

    public function update(int $iduser, array $data): bool
    {
        if ($iduser <= 0) {
            return false;
        }

        $nama = trim($data['nama'] ?? '');
        $username = trim($data['username'] ?? '');
        $role = trim($data['role'] ?? '');
        $nohp = trim($data['nohp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');
        $foto = trim($data['foto'] ?? '');

        if ($nama === '' || $username === '' || $role === '') {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET nama = ?,
                    username = ?,
                    role = ?,
                    nohp = ?,
                    alamat = ?,
                    foto = ?
                WHERE iduser = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssssi",
            $nama,
            $username,
            $role,
            $nohp,
            $alamat,
            $foto,
            $iduser
        );

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */

    public function updatePassword(int $iduser, string $password): bool
    {
        if ($iduser <= 0 || $password === '') {
            return false;
        }

        $infoHash = password_get_info($password);

        $passwordHash = (
            ($infoHash['algoName'] ?? 'unknown') !== 'unknown'
        )
            ? $password
            : password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE {$this->table}
                SET password = ?
                WHERE iduser = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "si",
            $passwordHash,
            $iduser
        );

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    /*
    |--------------------------------------------------------------------------
    | CEK APAKAH USER MEMILIKI DATA SISWA
    |--------------------------------------------------------------------------
    */

    public function memilikiDataSiswa(int $iduser): bool
    {
        $sql = "SELECT idsiswa
                FROM siswa
                WHERE iduser = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $iduser);
        $stmt->execute();

        $result = $stmt->get_result();
        $terhubung = $result->num_rows > 0;

        $stmt->close();

        return $terhubung;
    }

    /*
    |--------------------------------------------------------------------------
    | AKUN SISWA UNTUK DROPDOWN EDIT DATA SISWA
    |--------------------------------------------------------------------------
    */

    public function getAkunSiswaTersedia(int $idsiswa): array
    {
        $sql = "SELECT
                    u.iduser,
                    u.nama,
                    u.username
                FROM {$this->table} u
                WHERE LOWER(TRIM(COALESCE(u.role, ''))) = 'siswa'
                ORDER BY u.nama ASC";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [];
        }

        if (!$stmt->execute()) {
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS USER
    |--------------------------------------------------------------------------
    */

    public function delete(int $iduser): bool
    {
        if ($iduser <= 0) {
            return false;
        }

        try {
            $this->db->begin_transaction();

            $sqlSiswa = "UPDATE siswa
                         SET iduser = NULL
                         WHERE iduser = ?";

            $stmtSiswa = $this->db->prepare($sqlSiswa);

            if (!$stmtSiswa) {
                $this->db->rollback();
                return false;
            }

            $stmtSiswa->bind_param("i", $iduser);

            if (!$stmtSiswa->execute()) {
                $stmtSiswa->close();
                $this->db->rollback();
                return false;
            }

            $stmtSiswa->close();

            $sqlUser = "DELETE FROM {$this->table}
                        WHERE iduser = ?";

            $stmtUser = $this->db->prepare($sqlUser);

            if (!$stmtUser) {
                $this->db->rollback();
                return false;
            }

            $stmtUser->bind_param("i", $iduser);
            $stmtUser->execute();

            $berhasil = $stmtUser->affected_rows > 0;

            $stmtUser->close();

            if (!$berhasil) {
                $this->db->rollback();
                return false;
            }

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {
            $this->db->rollback();
            return false;
        }
    }
}
