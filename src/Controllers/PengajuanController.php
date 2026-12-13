<?php

namespace App\Controllers;

use App\Models\Pengajuan;
use mysqli;

class PengajuanController
{
    private mysqli $db;
    private Pengajuan $pengajuan;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->pengajuan = new Pengajuan($db);
    }

    /*
    |--------------------------------------------------------------------------
    | FUNGSI BANTU
    |--------------------------------------------------------------------------
    */

    private function redirect(string $halaman): void
    {
        $baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

        header('Location: ' . $baseUrl . '/index.php?halaman=' . $halaman);
        exit;
    }

    private function flash(string $jenis, string $pesan): void
    {
        if (function_exists('setFlash')) {
            \setFlash($jenis, $pesan);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN HALAMAN DENGAN LAYOUT BERSAMA
    |--------------------------------------------------------------------------
    */

    private function tampilkan(
        string $file,
        array $data = [],
        string $judul = 'Pengajuan Izin',
        string $deskripsi = ''
    ): void {
        $basePath = defined('BASE_PATH')
            ? BASE_PATH
            : dirname(__DIR__, 2);

        $lokasi = $basePath . '/views/Pengajuan/' . $file . '.php';

        if (!is_file($lokasi)) {
            http_response_code(404);
            exit('Halaman pengajuan tidak ditemukan: ' . $file);
        }

        // Meneruskan data controller ke halaman.
        extract($data, EXTR_SKIP);

        // Variabel yang digunakan layout bersama.
        $kontenHalaman = $lokasi;
        $judulHalaman = $judul;
        $deskripsiHalaman = $deskripsi;

        $fileLayout = $basePath . '/views/component/user/layout.php';

        if (!is_file($fileLayout)) {
            http_response_code(500);
            exit('File layout utama tidak ditemukan.');
        }

        require $fileLayout;
    }

    private function role(): string
    {
        $role = strtolower(trim((string) (
            $_SESSION['role']
            ?? $_SESSION['level']
            ?? $_SESSION['hak_akses']
            ?? ''
        )));

        if ($role === 'administrator') {
            return 'admin';
        }

        if ($role === 'guru piket') {
            return 'guru';
        }

        if ($role === 'murid') {
            return 'siswa';
        }

        return $role;
    }

    private function idUser(): int
    {
        return (int) ($_SESSION['iduser'] ?? 0);
    }

    private function isPetugas(): bool
    {
        return in_array($this->role(), ['admin', 'guru'], true);
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL ID SISWA YANG LOGIN
    |--------------------------------------------------------------------------
    */

    private function idSiswaAktif(): int
    {
        $iduser = $this->idUser();

        if ($iduser <= 0) {
            return 0;
        }

        $sql = "SELECT idsiswa
                FROM siswa
                WHERE iduser = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('i', $iduser);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return (int) ($data['idsiswa'] ?? 0);
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL ID GURU
    |--------------------------------------------------------------------------
    */

    private function idGuruAktif(): int
    {
        $sql = "SELECT iduser
                FROM user
                WHERE LOWER(TRIM(role)) = 'guru'
                ORDER BY iduser ASC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return 0;
        }

        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return (int) ($data['iduser'] ?? 0);
    }

    /*
    |--------------------------------------------------------------------------
    | CEK KEPEMILIKAN PENGAJUAN
    |--------------------------------------------------------------------------
    */

    private function pengajuanMilikSiswa(array $data): bool
    {
        return (int) ($data['idsiswa'] ?? 0)
            === $this->idSiswaAktif();
    }

    private function pengajuanMilikGuru(array $data): bool
    {
        if ($this->role() !== 'guru') {
            return true;
        }

        return (int) ($data['idguru'] ?? 0)
            === $this->idUser();
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGAJUAN ADMIN DAN GURU
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        if (!$this->isPetugas()) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses ke halaman ini.');
        }

        if ($this->role() === 'guru') {
            $daftarPengajuan = $this->pengajuan->getByGuru(
                $this->idUser()
            );
        } else {
            $daftarPengajuan = $this->pengajuan->getAll();
        }

        $this->tampilkan(
            'index',
            [
                'daftarPengajuan' => $daftarPengajuan,
                'dataPengajuan' => $daftarPengajuan
            ],
            'Data Pengajuan Izin',
            'Kelola dan pantau seluruh pengajuan izin siswa.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function create(): void
    {
        if ($this->role() !== 'siswa') {
            http_response_code(403);
            exit('Hanya siswa yang dapat membuat pengajuan.');
        }

        $idsiswa = $this->idSiswaAktif();

        if ($idsiswa <= 0) {
            $this->flash('danger', 'Data siswa tidak ditemukan.');
            $this->redirect('dashboardsiswa');
        }

        $this->tampilkan(
            'create',
            [
                'idsiswa' => $idsiswa
            ],
            'Buat Pengajuan Izin',
            'Isi formulir untuk mengajukan izin keluar kelas.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGAJUAN SISWA
    |--------------------------------------------------------------------------
    */

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('tambahpengajuan');
        }

        if ($this->role() !== 'siswa') {
            http_response_code(403);
            exit('Hanya siswa yang dapat membuat pengajuan.');
        }

        $idsiswa = $this->idSiswaAktif();

        if ($idsiswa <= 0) {
            $this->flash('danger', 'Data siswa tidak ditemukan.');
            $this->redirect('tambahpengajuan');
        }

        $idguru = $this->idGuruAktif();

        if ($idguru <= 0) {
            $this->flash(
                'danger',
                'Akun guru belum tersedia. Silakan hubungi administrator.'
            );

            $this->redirect('tambahpengajuan');
        }

        $data = [
            'idsiswa' => $idsiswa,
            'idguru' => $idguru,
            'alasan' => trim($_POST['alasan'] ?? ''),
            'tujuan' => trim($_POST['tujuan'] ?? ''),
            'waktukeluar' => trim($_POST['waktukeluar'] ?? '')
        ];

        if (
            $data['alasan'] === '' ||
            $data['tujuan'] === '' ||
            $data['waktukeluar'] === ''
        ) {
            $this->flash(
                'danger',
                'Semua data pengajuan harus diisi.'
            );

            $this->redirect('tambahpengajuan');
        }

        try {
            $berhasil = $this->pengajuan->create($data);
        } catch (\mysqli_sql_exception $e) {
            $berhasil = false;
        }

        if ($berhasil) {
            $this->flash(
                'success',
                'Pengajuan izin berhasil dikirim.'
            );

            $this->redirect('riwayatpengajuan');
        }

        $this->flash(
            'danger',
            'Pengajuan izin gagal disimpan. Silakan periksa kembali data.'
        );

        $this->redirect('tambahpengajuan');
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PENGAJUAN SISWA
    |--------------------------------------------------------------------------
    */

    public function riwayat(): void
    {
        if ($this->role() !== 'siswa') {
            http_response_code(403);
            exit('Halaman ini hanya untuk siswa.');
        }

        $idsiswa = $this->idSiswaAktif();

        if ($idsiswa <= 0) {
            $this->flash('danger', 'Data siswa tidak ditemukan.');
            $this->redirect('dashboardsiswa');
        }

        $daftarPengajuan = $this->pengajuan->getBySiswa($idsiswa);

        $this->tampilkan(
            'riwayat',
            [
                'daftarPengajuan' => $daftarPengajuan,
                'dataPengajuan' => $daftarPengajuan
            ],
            'Riwayat Pengajuan Izin',
            'Lihat seluruh riwayat pengajuan izin kamu.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function show(): void
    {
        if (!$this->isPetugas()) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses ke halaman ini.');
        }

        $idpengajuan = (int) (
            $_GET['id']
            ?? $_GET['idpengajuan']
            ?? 0
        );

        if ($idpengajuan <= 0) {
            $this->flash('danger', 'ID pengajuan tidak valid.');
            $this->redirect('pengajuan');
        }

        $dataPengajuan = $this->pengajuan->getById($idpengajuan);

        if (!$dataPengajuan) {
            $this->flash('danger', 'Data pengajuan tidak ditemukan.');
            $this->redirect('pengajuan');
        }

        if (!$this->pengajuanMilikGuru($dataPengajuan)) {
            http_response_code(403);
            exit('Pengajuan ini bukan tanggung jawab akun guru ini.');
        }

        $this->tampilkan(
            'show',
            [
                'dataPengajuan' => $dataPengajuan,
                'pengajuan' => $dataPengajuan
            ],
            'Detail Pengajuan Izin',
            'Periksa informasi dan proses pengajuan izin siswa.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function edit(): void
    {
        if ($this->role() !== 'siswa') {
            http_response_code(403);
            exit('Hanya siswa yang dapat mengubah pengajuan.');
        }

        $idpengajuan = (int) (
            $_GET['id']
            ?? $_GET['idpengajuan']
            ?? 0
        );

        $dataPengajuan = $this->pengajuan->getById($idpengajuan);

        if (
            !$dataPengajuan ||
            !$this->pengajuanMilikSiswa($dataPengajuan)
        ) {
            $this->flash('danger', 'Data pengajuan tidak ditemukan.');
            $this->redirect('riwayatpengajuan');
        }

        if (($dataPengajuan['status'] ?? '') !== 'Menunggu') {
            $this->flash(
                'warning',
                'Pengajuan yang sudah diproses tidak dapat diubah.'
            );

            $this->redirect('riwayatpengajuan');
        }

        $this->tampilkan(
            'edit',
            [
                'dataPengajuan' => $dataPengajuan,
                'pengajuan' => $dataPengajuan
            ],
            'Edit Pengajuan Izin',
            'Perbarui informasi pengajuan izin kamu.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('riwayatpengajuan');
        }

        if ($this->role() !== 'siswa') {
            http_response_code(403);
            exit('Kamu tidak memiliki akses.');
        }

        $idpengajuan = (int) (
            $_POST['idpengajuan']
            ?? $_POST['id']
            ?? 0
        );

        $dataLama = $this->pengajuan->getById($idpengajuan);

        if (
            !$dataLama ||
            !$this->pengajuanMilikSiswa($dataLama)
        ) {
            $this->flash('danger', 'Data pengajuan tidak ditemukan.');
            $this->redirect('riwayatpengajuan');
        }

        if (($dataLama['status'] ?? '') !== 'Menunggu') {
            $this->flash(
                'warning',
                'Pengajuan yang sudah diproses tidak dapat diubah.'
            );

            $this->redirect('riwayatpengajuan');
        }

        $data = [
            'alasan' => trim($_POST['alasan'] ?? ''),
            'tujuan' => trim($_POST['tujuan'] ?? ''),
            'waktukeluar' => trim($_POST['waktukeluar'] ?? '')
        ];

        if (
            $data['alasan'] === '' ||
            $data['tujuan'] === '' ||
            $data['waktukeluar'] === ''
        ) {
            $this->flash('danger', 'Semua data harus diisi.');

            $this->redirect(
                'editpengajuan&id=' . $idpengajuan
            );
        }

        $berhasil = $this->pengajuan->update(
            $idpengajuan,
            $data
        );

        if ($berhasil) {
            $this->flash(
                'success',
                'Pengajuan berhasil diperbarui.'
            );

            $this->redirect('riwayatpengajuan');
        }

        $this->flash(
            'danger',
            'Pengajuan gagal diperbarui.'
        );

        $this->redirect(
            'editpengajuan&id=' . $idpengajuan
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SETUJUI PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function setujui(): void
    {
        $this->prosesStatus('Disetujui');
    }

    /*
    |--------------------------------------------------------------------------
    | TOLAK PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function tolak(): void
    {
        $this->prosesStatus('Ditolak');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES PERUBAHAN STATUS
    |--------------------------------------------------------------------------
    */

    private function prosesStatus(string $status): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajuan');
        }

        if (!$this->isPetugas()) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses.');
        }

        $idpengajuan = (int) (
            $_POST['idpengajuan']
            ?? $_POST['id']
            ?? 0
        );

        if ($idpengajuan <= 0) {
            $this->flash('danger', 'ID pengajuan tidak valid.');
            $this->redirect('pengajuan');
        }

        $dataPengajuan = $this->pengajuan->getById($idpengajuan);

        if (!$dataPengajuan) {
            $this->flash('danger', 'Data pengajuan tidak ditemukan.');
            $this->redirect('pengajuan');
        }

        if (!$this->pengajuanMilikGuru($dataPengajuan)) {
            http_response_code(403);
            exit('Pengajuan ini bukan tanggung jawab akun guru ini.');
        }

        if (($dataPengajuan['status'] ?? '') !== 'Menunggu') {
            $this->flash(
                'warning',
                'Pengajuan ini sudah diproses sebelumnya.'
            );

            $this->redirect(
                'lihatpengajuan&id=' . $idpengajuan
            );
        }

        $berhasil = $this->pengajuan->updateStatus(
            $idpengajuan,
            $status
        );

        if ($berhasil) {
            $pesan = $status === 'Disetujui'
                ? 'Pengajuan berhasil disetujui.'
                : 'Pengajuan berhasil ditolak.';

            $this->flash('success', $pesan);
        } else {
            $this->flash(
                'danger',
                'Status pengajuan gagal diperbarui.'
            );
        }

        $this->redirect(
            'lihatpengajuan&id=' . $idpengajuan
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajuan');
        }

        if ($this->role() !== 'admin') {
            http_response_code(403);
            exit('Hanya admin yang dapat menghapus pengajuan.');
        }

        $idpengajuan = (int) (
            $_POST['idpengajuan']
            ?? $_POST['id']
            ?? 0
        );

        if ($idpengajuan <= 0) {
            $this->flash('danger', 'ID pengajuan tidak valid.');
            $this->redirect('pengajuan');
        }

        $berhasil = $this->pengajuan->delete($idpengajuan);

        if ($berhasil) {
            $this->flash('success', 'Pengajuan berhasil dihapus.');
        } else {
            $this->flash('danger', 'Pengajuan gagal dihapus.');
        }

        $this->redirect('pengajuan');
    }
}
