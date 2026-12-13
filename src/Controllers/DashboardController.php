<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pengajuan;
use mysqli;

class DashboardController
{
    private mysqli $db;
    private User $user;
    private Siswa $siswa;
    private Kelas $kelas;
    private Pengajuan $pengajuan;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->user = new User($db);
        $this->siswa = new Siswa($db);
        $this->kelas = new Kelas($db);
        $this->pengajuan = new Pengajuan($db);
    }

    /*
    |--------------------------------------------------------------------------
    | CEK ROLE DAN LOGIN
    |--------------------------------------------------------------------------
    */

    private function cekRole(string $role): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $roleAktif = strtolower(trim((string) (
            $_SESSION['role']
            ?? $_SESSION['level']
            ?? $_SESSION['hak_akses']
            ?? $_SESSION['tipe_user']
            ?? ''
        )));

        $aliasRole = [
            'administrator' => 'admin',
            'guru piket' => 'guru',
            'murid' => 'siswa'
        ];

        $roleAktif = $aliasRole[$roleAktif] ?? $roleAktif;

        $login = $_SESSION['login'] ?? false;

        if (
            !in_array($login, [true, 1, '1', 'true', 'yes'], true)
            || $roleAktif !== $role
        ) {
            $halamanLogin = $role === 'siswa'
                ? 'loginsiswa'
                : 'loginuser';

            header(
                'Location: ' . rtrim(BASE_URL, '/') .
                '/index.php?halaman=' . $halamanLogin
            );

            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function dashboardadmin(): void
    {
        $this->cekRole('admin');

        // DATA PENGGUNA

        $daftarUser = $this->user->getAll();

        if (!is_array($daftarUser)) {
            $daftarUser = [];
        }

        $totalUser = count($daftarUser);

        // DATA SISWA DAN KELAS

        $dataSiswa = $this->siswa->getAll();
        $dataKelas = $this->kelas->getAll();

        $totalSiswa = is_array($dataSiswa)
            ? count($dataSiswa)
            : 0;

        $totalKelas = is_array($dataKelas)
            ? count($dataKelas)
            : 0;

        // STATISTIK PENGAJUAN

        $totalPengajuan = $this->pengajuan->countAll();

        $totalMenunggu = $this->pengajuan->countByStatus('Menunggu');

        $totalDisetujui = $this->pengajuan->countByStatus('Disetujui');

        $totalDitolak = $this->pengajuan->countByStatus('Ditolak');

        // PENGAJUAN TERBARU

        $dataPengajuan = $this->pengajuan->getAll();

        if (!is_array($dataPengajuan)) {
            $dataPengajuan = [];
        }

        $daftarPengajuan = [];

        foreach ($dataPengajuan as $item) {
            $daftarPengajuan[] = [
                'idpengajuan' => $item['idpengajuan'] ?? 0,
                'namasiswa' => $item['namasiswa'] ?? '-',
                'tujuan' => $item['tujuan'] ?? '-',
                'alasan' => $item['alasan'] ?? '-',
                'waktukeluar' => $item['waktukeluar'] ?? '-',
                'status' => $item['status'] ?? 'Menunggu'
            ];
        }

        $daftarPengajuan = array_slice($daftarPengajuan, 0, 5);

        // TAMPILKAN LAYOUT BERSAMA

        $kontenHalaman = BASE_PATH . '/views/Dashboard/admin.php';

        $judulHalaman = 'Dashboard Admin';

        $deskripsiHalaman = 'Ringkasan data dan pengelolaan IzinLink';

        require BASE_PATH . '/views/component/user/layout.php';
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD GURU
    |--------------------------------------------------------------------------
    */

    public function dashboardguru(): void
    {
        $this->cekRole('guru');

        // DATA PENGAJUAN

        $dataPengajuan = $this->pengajuan->getAll();

        if (!is_array($dataPengajuan)) {
            $dataPengajuan = [];
        }

        $totalPengajuan = count($dataPengajuan);

        $totalMenunggu = 0;
        $totalDisetujui = 0;
        $totalDitolak = 0;

        foreach ($dataPengajuan as $item) {
            $status = strtolower(
                trim((string) ($item['status'] ?? ''))
            );

            if ($status === 'menunggu') {
                $totalMenunggu++;
            } elseif ($status === 'disetujui') {
                $totalDisetujui++;
            } elseif ($status === 'ditolak') {
                $totalDitolak++;
            }
        }

        // LIMA PENGAJUAN TERBARU

        $pengajuanTerbaru = array_slice($dataPengajuan, 0, 5);

        $daftarPengajuan = $pengajuanTerbaru;

        // TAMPILKAN LAYOUT BERSAMA

        $kontenHalaman = BASE_PATH . '/views/Dashboard/guru.php';

        $judulHalaman = 'Dashboard Guru';

        $deskripsiHalaman = 'Pengelolaan pengajuan izin siswa IzinLink';

        require BASE_PATH . '/views/component/user/layout.php';
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SISWA
    |--------------------------------------------------------------------------
    */

    public function dashboardsiswa(): void
    {
        $this->cekRole('siswa');

        // IDENTITAS PENGGUNA

        $iduser = (int) ($_SESSION['iduser'] ?? 0);

        if ($iduser <= 0) {
            header(
                'Location: ' . rtrim(BASE_URL, '/') .
                '/index.php?halaman=loginsiswa'
            );

            exit;
        }

        // AMBIL DATA SISWA

        $dataSiswa = $this->siswa->getByUserId($iduser);

        if (!$dataSiswa || empty($dataSiswa['idsiswa'])) {
            header(
                'Location: ' . rtrim(BASE_URL, '/') .
                '/index.php?halaman=loginsiswa&pesan=siswatidakditemukan'
            );

            exit;
        }

        $idsiswa = (int) $dataSiswa['idsiswa'];

        // AMBIL DATA USER

        $dataUser = $this->user->getById($iduser);

        if (!$dataUser) {
            header(
                'Location: ' . rtrim(BASE_URL, '/') .
                '/index.php?halaman=loginsiswa'
            );

            exit;
        }

        $roleUser = strtolower(
            trim((string) ($dataUser['role'] ?? ''))
        );

        if ($roleUser !== 'siswa') {
            http_response_code(403);
            exit('Akses dashboard siswa ditolak.');
        }

        // GABUNGKAN DATA PROFIL

        $dataProfil = array_merge($dataSiswa, $dataUser);

        $namaSiswa = trim(
            (string) ($dataUser['nama'] ?? 'Siswa')
        );

        // PERBARUI SESSION

        $_SESSION['nama'] = $namaSiswa;
        $_SESSION['namauser'] = $namaSiswa;
        $_SESSION['nama_lengkap'] = $namaSiswa;
        $_SESSION['namasiswa'] = $namaSiswa;
        $_SESSION['username'] = $dataUser['username'] ?? '';
        $_SESSION['foto'] = $dataUser['foto'] ?? '';

        // AMBIL PENGAJUAN MILIK SISWA

        $dataPengajuan = $this->pengajuan->getBySiswa($idsiswa);

        if (!is_array($dataPengajuan)) {
            $dataPengajuan = [];
        }

        // HITUNG STATISTIK

        $totalPengajuan = count($dataPengajuan);

        $totalMenunggu = 0;
        $totalDisetujui = 0;
        $totalDitolak = 0;

        foreach ($dataPengajuan as $item) {
            $status = strtolower(
                trim((string) ($item['status'] ?? ''))
            );

            if ($status === 'menunggu') {
                $totalMenunggu++;
            } elseif ($status === 'disetujui') {
                $totalDisetujui++;
            } elseif ($status === 'ditolak') {
                $totalDitolak++;
            }
        }

        // LIMA PENGAJUAN TERBARU

        $pengajuanTerbaru = array_slice($dataPengajuan, 0, 5);

        $daftarPengajuan = $pengajuanTerbaru;

        // TAMPILKAN LAYOUT BERSAMA

        $kontenHalaman = BASE_PATH . '/views/Dashboard/siswa.php';

        $judulHalaman = 'Dashboard Siswa';

        $deskripsiHalaman = 'Ringkasan pengajuan izin keluar kelas';

        require BASE_PATH . '/views/component/user/layout.php';
    }
}
