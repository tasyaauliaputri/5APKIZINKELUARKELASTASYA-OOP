<?php

namespace App\Models;

use mysqli;

class Kelas
{
    private mysqli $db;
    private string $table = "kelas";

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data kelas dengan urutan rapi
    public function getAll(): array
    {
        $sql = "
            SELECT *
            FROM {$this->table}
            ORDER BY
                CASE
                    WHEN UPPER(namakelas) LIKE 'X %' THEN 1
                    WHEN UPPER(namakelas) LIKE 'XI %' THEN 2
                    WHEN UPPER(namakelas) LIKE 'XII %' THEN 3
                    ELSE 4
                END ASC,

                CASE
                    WHEN UPPER(namakelas) LIKE '%RPL%' THEN 1
                    WHEN UPPER(namakelas) LIKE '%DKV%' THEN 2
                    WHEN UPPER(namakelas) LIKE '%APT%' THEN 3
                    WHEN UPPER(namakelas) LIKE '%APHP%' THEN 4
                    WHEN UPPER(namakelas) LIKE '%ATU%' THEN 5
                    WHEN UPPER(namakelas) LIKE '%ATPH%' THEN 6
                    WHEN UPPER(namakelas) LIKE '%APAT%' THEN 7
                    ELSE 8
                END ASC,

                CASE
                    WHEN namakelas REGEXP '[0-9]+$'
                    THEN CAST(
                        SUBSTRING_INDEX(namakelas, ' ', -1)
                        AS UNSIGNED
                    )
                    ELSE 0
                END ASC,

                namakelas ASC
        ";

        $result = $this->db->query($sql);

        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    // Mengambil kelas berdasarkan ID
    public function getById(int $idkelas): ?array
    {
        $sql = "
            SELECT *
            FROM {$this->table}
            WHERE idkelas = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idkelas);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    // Menambahkan kelas
    public function create(array $data): bool
    {
        $namakelas = trim($data['namakelas'] ?? '');

        if ($namakelas === '') {
            return false;
        }

        $sql = "
            INSERT INTO {$this->table} (namakelas)
            VALUES (?)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $namakelas);

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    // Mengubah nama kelas
    public function update(int $idkelas, array $data): bool
    {
        $namakelas = trim($data['namakelas'] ?? '');

        if ($namakelas === '') {
            return false;
        }

        $sql = "
            UPDATE {$this->table}
            SET namakelas = ?
            WHERE idkelas = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $namakelas, $idkelas);

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    // Menghapus kelas
    public function delete(int $idkelas): bool
    {
        $sql = "
            DELETE FROM {$this->table}
            WHERE idkelas = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idkelas);

        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }
}