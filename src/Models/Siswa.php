<?php

namespace App\Models;

use mysqli;

class Siswa
{
    private mysqli $db;
    private string $table = "siswa";

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data siswa beserta nama dan kelas
    public function getAll(): array
    {
        $sql = "SELECT
                    s.idsiswa,
                    s.iduser,
                    s.idkelas,
                    COALESCE(u.nama, 'Akun tidak tersedia') AS nama,
                    u.username,
                    u.nohp,
                    u.alamat,
                    u.foto,
                    k.namakelas
                FROM {$this->table} s
                LEFT JOIN user u ON s.iduser = u.iduser
                INNER JOIN kelas k ON s.idkelas = k.idkelas
                ORDER BY s.idsiswa DESC";

        $result = $this->db->query($sql);
        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    // Mengambil data siswa berdasarkan ID
    public function getById(int $idsiswa): ?array
    {
        $sql = "SELECT
                    s.idsiswa,
                    s.iduser,
                    s.idkelas,
                    COALESCE(u.nama, 'Akun tidak tersedia') AS nama,
                    u.username,
                    u.nohp,
                    u.alamat,
                    u.foto,
                    k.namakelas
                FROM {$this->table} s
                LEFT JOIN user u ON s.iduser = u.iduser
                INNER JOIN kelas k ON s.idkelas = k.idkelas
                WHERE s.idsiswa = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idsiswa);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    // Mengambil data siswa berdasarkan ID pengguna
    public function getByUserId(int $iduser): ?array
    {
        $sql = "SELECT
                    s.idsiswa,
                    s.iduser,
                    s.idkelas,
                    u.nama,
                    u.username,
                    u.nohp,
                    u.alamat,
                    u.foto,
                    k.namakelas
                FROM {$this->table} s
                LEFT JOIN user u ON s.iduser = u.iduser
                INNER JOIN kelas k ON s.idkelas = k.idkelas
                WHERE s.iduser = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    // Menambahkan data siswa
    public function create(array $data): bool
    {
        $iduser = (int) ($data['iduser'] ?? 0);
        $idkelas = (int) ($data['idkelas'] ?? 0);

        if ($iduser <= 0 || $idkelas <= 0) {
            return false;
        }

        $sql = "INSERT INTO {$this->table} (iduser, idkelas)
                VALUES (?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $iduser, $idkelas);

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // Mengubah akun pengguna dan kelas siswa
    public function update(int $idsiswa, array $data): bool
    {
        $iduser = (int) ($data['iduser'] ?? 0);
        $idkelas = (int) ($data['idkelas'] ?? 0);

        if ($idsiswa <= 0 || $iduser <= 0 || $idkelas <= 0) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET iduser = ?,
                    idkelas = ?
                WHERE idsiswa = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $iduser, $idkelas, $idsiswa);

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // Menghapus data siswa
    public function delete(int $idsiswa): bool
    {
        if ($idsiswa <= 0) {
            return false;
        }

        $sql = "DELETE FROM {$this->table}
                WHERE idsiswa = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idsiswa);

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }
}
