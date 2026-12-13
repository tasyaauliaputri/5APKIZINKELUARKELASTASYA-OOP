<?php

namespace App\Controllers;

use mysqli;

class LaporanController
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil data laporan berdasarkan rentang tanggal.
     */
    private function getLaporan(
        string $tanggalAwal,
        string $tanggalAkhir
    ): array {
        $sql = "SELECT
                    p.*,
                    u.nama AS namasiswa,
                    k.namakelas,
                    g.nama AS namaguru
                FROM pengajuan p
                INNER JOIN siswa s ON p.idsiswa = s.idsiswa
                INNER JOIN user u ON s.iduser = u.iduser
                LEFT JOIN kelas k ON s.idkelas = k.idkelas
                LEFT JOIN user g ON p.idguru = g.iduser
                WHERE p.waktukeluar >= ?
                  AND p.waktukeluar < ?
                ORDER BY p.waktukeluar DESC";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new \RuntimeException(
                'Gagal menyiapkan query laporan: ' . $this->db->error
            );
        }

        $stmt->bind_param(
            "ss",
            $tanggalAwal,
            $tanggalAkhir
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        return $data;
    }

    /**
     * Menghitung jumlah pengajuan berdasarkan status.
     */
    private function hitungStatistik(array $daftarLaporan): array
    {
        $totalPengajuan = count($daftarLaporan);
        $totalMenunggu = 0;
        $totalDisetujui = 0;
        $totalDitolak = 0;

        foreach ($daftarLaporan as $item) {
            $status = $item['status'] ?? '';

            if ($status === 'Menunggu') {
                $totalMenunggu++;
            } elseif ($status === 'Disetujui') {
                $totalDisetujui++;
            } elseif ($status === 'Ditolak') {
                $totalDitolak++;
            }
        }

        return [
            'totalPengajuan' => $totalPengajuan,
            'totalMenunggu' => $totalMenunggu,
            'totalDisetujui' => $totalDisetujui,
            'totalDitolak' => $totalDitolak,
        ];
    }

    /**
     * Menampilkan halaman laporan melalui layout utama.
     */
    private function tampilkanLaporan(
        string $file,
        array $data,
        string $judul,
        string $deskripsi
    ): void {
        $lokasi = BASE_PATH . '/views/Laporan/' . $file . '.php';

        if (!is_file($lokasi)) {
            http_response_code(404);
            exit('Halaman laporan tidak ditemukan.');
        }

        // Data laporan tersedia di dalam file tampilan.
        extract($data, EXTR_SKIP);

        // Konfigurasi layout utama.
        $kontenHalaman = $lokasi;
        $judulHalaman = $judul;
        $deskripsiHalaman = $deskripsi;

        // Navbar, sidebar, dan footer ditampilkan satu kali oleh layout.
        require BASE_PATH . '/views/component/user/layout.php';
    }

    /**
     * Laporan harian.
     */
    public function harian(): void
    {
        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');

        $tanggalObj = \DateTime::createFromFormat(
            '!Y-m-d',
            $tanggal
        );

        if (
            !$tanggalObj ||
            $tanggalObj->format('Y-m-d') !== $tanggal
        ) {
            $tanggal = date('Y-m-d');
        }

        $tanggalAwal = $tanggal . ' 00:00:00';

        $tanggalAkhir = date(
            'Y-m-d H:i:s',
            strtotime($tanggal . ' +1 day')
        );

        $daftarLaporan = $this->getLaporan(
            $tanggalAwal,
            $tanggalAkhir
        );

        $statistik = $this->hitungStatistik($daftarLaporan);

        $this->tampilkanLaporan(
            'harian',
            array_merge(
                [
                    'tanggal' => $tanggal,
                    'daftarLaporan' => $daftarLaporan,
                ],
                $statistik
            ),
            'Laporan Harian',
            'Laporan pengajuan izin siswa berdasarkan tanggal.'
        );
    }

    /**
     * Laporan bulanan.
     */
    public function bulanan(): void
    {
        $bulan = (int) ($_GET['bulan'] ?? date('m'));
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('m');
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $tanggalAwal = sprintf(
            '%04d-%02d-01 00:00:00',
            $tahun,
            $bulan
        );

        $tanggalAkhir = date(
            'Y-m-d H:i:s',
            strtotime($tanggalAwal . ' +1 month')
        );

        $daftarLaporan = $this->getLaporan(
            $tanggalAwal,
            $tanggalAkhir
        );

        $statistik = $this->hitungStatistik($daftarLaporan);

        $this->tampilkanLaporan(
            'bulanan',
            array_merge(
                [
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'daftarLaporan' => $daftarLaporan,
                ],
                $statistik
            ),
            'Laporan Bulanan',
            'Laporan pengajuan izin siswa berdasarkan bulan.'
        );
    }

    /**
     * Laporan tahunan.
     */
    public function tahunan(): void
    {
        $tahun = (int) ($_GET['tahun'] ?? date('Y'));

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $tanggalAwal = $tahun . '-01-01 00:00:00';

        $tanggalAkhir = ($tahun + 1) . '-01-01 00:00:00';

        $daftarLaporan = $this->getLaporan(
            $tanggalAwal,
            $tanggalAkhir
        );

        $statistik = $this->hitungStatistik($daftarLaporan);

        $this->tampilkanLaporan(
            'tahunan',
            array_merge(
                [
                    'tahun' => $tahun,
                    'daftarLaporan' => $daftarLaporan,
                ],
                $statistik
            ),
            'Laporan Tahunan',
            'Laporan pengajuan izin siswa berdasarkan tahun.'
        );
    }
}
