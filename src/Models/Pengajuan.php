<?php

namespace App\Models;

use mysqli;

class Pengajuan
{
    private mysqli $db;
    private string $table = "pengajuan";

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh pengajuan beserta nama siswa dan guru
    public function getAll(): array
    {
        $sql = "SELECT
                    p.*,
                    us.nama AS namasiswa,
                    ug.nama AS namaguru,
                    k.namakelas
                FROM {$this->table} p
                INNER JOIN siswa s ON p.idsiswa = s.idsiswa
                INNER JOIN user us ON s.iduser = us.iduser
                LEFT JOIN user ug ON p.idguru = ug.iduser
                LEFT JOIN kelas k ON s.idkelas = k.idkelas
                ORDER BY p.idpengajuan DESC";

        $result = $this->db->query($sql);
        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    // Mengambil pengajuan berdasarkan ID
    public function getById(int $idpengajuan): ?array
    {
        $sql = "SELECT
                    p.*,
                    us.nama AS namasiswa,
                    ug.nama AS namaguru,
                    k.namakelas
                FROM {$this->table} p
                INNER JOIN siswa s ON p.idsiswa = s.idsiswa
                INNER JOIN user us ON s.iduser = us.iduser
                LEFT JOIN user ug ON p.idguru = ug.iduser
                LEFT JOIN kelas k ON s.idkelas = k.idkelas
                WHERE p.idpengajuan = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $idpengajuan);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    // Mengambil riwayat pengajuan milik siswa
    public function getBySiswa(int $idsiswa): array
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE idsiswa = ?
                ORDER BY idpengajuan DESC";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $idsiswa);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        return $data;
    }

    // Mengambil pengajuan untuk dashboard Guru
    public function getByGuru(int $idguru): array
    {
        $sql = "SELECT
                    p.*,
                    u.nama AS namasiswa,
                    ug.nama AS namaguru,
                    k.namakelas
                FROM {$this->table} p
                INNER JOIN siswa s ON p.idsiswa = s.idsiswa
                INNER JOIN user u ON s.iduser = u.iduser
                LEFT JOIN user ug ON p.idguru = ug.iduser
                LEFT JOIN kelas k ON s.idkelas = k.idkelas
                WHERE p.idguru = ?
                   OR p.idguru IS NULL
                ORDER BY p.idpengajuan DESC";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $idguru);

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

    // Menambahkan pengajuan izin
    public function create(array $data): bool
    {
        $idsiswa = (int) ($data['idsiswa'] ?? 0);

        $idguru = isset($data['idguru']) && $data['idguru'] !== ''
            ? (int) $data['idguru']
            : null;

        $alasan = trim($data['alasan'] ?? '');
        $tujuan = trim($data['tujuan'] ?? '');
        $waktukeluar = trim($data['waktukeluar'] ?? '');

        if (
            $idsiswa <= 0 ||
            $alasan === '' ||
            $tujuan === '' ||
            $waktukeluar === ''
        ) {
            return false;
        }

        $status = "Menunggu";

        $sql = "INSERT INTO {$this->table}
                (idsiswa, idguru, alasan, tujuan, waktukeluar, status)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "iissss",
            $idsiswa,
            $idguru,
            $alasan,
            $tujuan,
            $waktukeluar,
            $status
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // Mengubah informasi pengajuan
    public function update(int $idpengajuan, array $data): bool
    {
        $alasan = trim($data['alasan'] ?? '');
        $tujuan = trim($data['tujuan'] ?? '');
        $waktukeluar = trim($data['waktukeluar'] ?? '');

        if (
            $alasan === '' ||
            $tujuan === '' ||
            $waktukeluar === ''
        ) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET alasan = ?,
                    tujuan = ?,
                    waktukeluar = ?
                WHERE idpengajuan = ?
                AND status = 'Menunggu'";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssi",
            $alasan,
            $tujuan,
            $waktukeluar,
            $idpengajuan
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // Mengubah status pengajuan
    public function updateStatus(
        int $idpengajuan,
        string $status
    ): bool {

        $daftarStatus = ['Disetujui', 'Ditolak'];

        if (
            $idpengajuan <= 0 ||
            !in_array($status, $daftarStatus, true)
        ) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET status = ?
                WHERE idpengajuan = ?
                AND status = 'Menunggu'";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "si",
            $status,
            $idpengajuan
        );

        $berhasil = $stmt->execute()
            && $stmt->affected_rows > 0;

        $stmt->close();

        return $berhasil;
    }

    // Menghapus pengajuan
    public function delete(int $idpengajuan): bool
    {
        $sql = "DELETE FROM {$this->table}
                WHERE idpengajuan = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $idpengajuan);

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // Menghitung jumlah seluruh pengajuan
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table}";

        $result = $this->db->query($sql);

        if (!$result) {
            return 0;
        }

        $data = $result->fetch_assoc();

        return (int) ($data['total'] ?? 0);
    }

    // Menghitung pengajuan berdasarkan status
    public function countByStatus(string $status): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table}
                WHERE status = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param("s", $status);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return (int) ($data['total'] ?? 0);
    }
}
