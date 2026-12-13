<?php

namespace App\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use mysqli;

class SiswaController
{
    private mysqli $db;
    private Siswa $siswa;
    private User $user;
    private Kelas $kelas;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->siswa = new Siswa($db);
        $this->user = new User($db);
        $this->kelas = new Kelas($db);
    }

    private function mulaiSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function redirect(string $halaman): void
    {
        header(
            'Location: ' . BASE_URL . '/index.php?halaman=' . $halaman
        );
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI ROLE SISWA
    |--------------------------------------------------------------------------
    */

    private function akunSiswaAktif(): bool
    {
        $this->mulaiSession();

        $role = strtolower(trim((string) ($_SESSION['role'] ?? '')));

        return in_array($role, ['siswa', 'murid'], true);
    }

    /*
    |--------------------------------------------------------------------------
    | LAYOUT HALAMAN PROFIL SISWA
    |--------------------------------------------------------------------------
    */

    private function tampilkanLayoutProfil(
        string $konten,
        string $judul,
        string $deskripsi = '',
        array $data = []
    ): void {
        extract($data, EXTR_SKIP);

        $kontenHalaman = BASE_PATH . $konten;
        $judulHalaman = $judul;
        $deskripsiHalaman = $deskripsi;

        require BASE_PATH . '/views/component/user/layout.php';
    }

    /*
    |--------------------------------------------------------------------------
    | KERANGKA HALAMAN ADMIN DAN GURU
    |--------------------------------------------------------------------------
    */

    private function bukaLayoutAdmin(): void
    {
        ?>

        <style>
            *,
            *::before,
            *::after {
                box-sizing: border-box;
            }

            html,
            body {
                width: 100%;
                min-height: 100%;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Poppins', sans-serif;
                background: #fff8fb;
                color: #49333f;
                overflow-x: hidden;
            }

            .admin-layout {
                display: block;
                width: 100%;
                min-height: 100vh;
                margin: 0;
                padding: 0;
            }

            .admin-layout > .izin-sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                bottom: 0 !important;
                width: 255px !important;
                min-width: 255px !important;
                max-width: 255px !important;
                height: 100vh !important;
                height: 100dvh !important;
                z-index: 1100 !important;
            }

            .admin-dashboard {
                display: flex;
                flex-direction: column;
                width: calc(100% - 255px);
                max-width: calc(100% - 255px);
                min-width: 0;
                min-height: 100vh;
                margin-left: 255px;
                margin-right: 0;
                padding: 0;
                overflow-x: hidden;
                background: #fff8fb;
            }

            .admin-content {
                width: 100%;
                max-width: 1600px;
                min-width: 0;
                margin: 0 auto;
                padding: 27px 30px;
                overflow: visible;
            }

            .admin-content > * {
                max-width: 100%;
                min-width: 0;
            }

            .admin-content .izin-navbar {
                width: 100%;
                max-width: 100%;
                min-width: 0;
                margin-left: 0;
                margin-right: 0;
            }

            .admin-content .table-responsive {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
            }

            @media (max-width: 900px) {
                .admin-dashboard {
                    display: block;
                    width: 100%;
                    max-width: 100%;
                    min-width: 0;
                    min-height: 100vh;
                    margin: 0;
                    padding: 0;
                }

                .admin-content {
                    width: 100%;
                    max-width: 100%;
                    min-width: 0;
                    margin: 0;
                    padding: 70px 16px 22px;
                }
            }

            @media (max-width: 576px) {
                .admin-content {
                    padding: 70px 12px 18px;
                }
            }
        </style>

        <div class="admin-layout">

            <?php require BASE_PATH . '/views/component/user/sidebar.php'; ?>

            <main class="admin-dashboard">

                <div class="admin-content">

                    <?php require BASE_PATH . '/views/component/user/navbar.php'; ?>

        <?php
    }

    private function tutupLayoutAdmin(): void
    {
        ?>

                </div>

            </main>

        </div>

        <?php
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN SELURUH DATA SISWA
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        $daftarSiswa = $this->siswa->getAll();

        $this->bukaLayoutAdmin();

        require BASE_PATH . '/views/Siswa/index.php';

        $this->tutupLayoutAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH SISWA
    |--------------------------------------------------------------------------
    */

    public function create(): void
    {
        $semuaUser = $this->user->getAll();
        $daftarKelas = $this->kelas->getAll();

        $daftarUser = [];

        foreach ($semuaUser as $user) {
            if (
                strtolower(trim($user['role'] ?? '')) !== 'siswa'
            ) {
                continue;
            }

            $siswaLama = $this->siswa->getByUserId(
                (int) ($user['iduser'] ?? 0)
            );

            if (!$siswaLama) {
                $daftarUser[] = $user;
            }
        }

        $this->bukaLayoutAdmin();

        require BASE_PATH . '/views/Siswa/create.php';

        $this->tutupLayoutAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN SISWA
    |--------------------------------------------------------------------------
    */

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('siswa');
        }

        $iduser = (int) ($_POST['iduser'] ?? 0);
        $idkelas = (int) ($_POST['idkelas'] ?? 0);

        if ($iduser <= 0 || $idkelas <= 0) {
            $this->redirect('tambahsiswa&pesan=kosong');
        }

        $dataUser = $this->user->getById($iduser);
        $dataKelas = $this->kelas->getById($idkelas);
        $dataSiswaLama = $this->siswa->getByUserId($iduser);

        if (
            !$dataUser ||
            !$dataKelas ||
            $dataSiswaLama ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'siswa'
        ) {
            $this->redirect('tambahsiswa&pesan=gagal');
        }

        $berhasil = $this->siswa->create([
            'iduser' => $iduser,
            'idkelas' => $idkelas
        ]);

        $this->redirect(
            $berhasil
                ? 'siswa&pesan=tambahberhasil'
                : 'tambahsiswa&pesan=gagal'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL SISWA
    |--------------------------------------------------------------------------
    */

    public function show(): void
    {
        $idsiswa = (int) ($_GET['id'] ?? 0);

        $dataSiswa = $this->siswa->getById($idsiswa);

        if (!$dataSiswa) {
            $this->redirect('siswa&pesan=tidakditemukan');
        }

        $this->bukaLayoutAdmin();

        require BASE_PATH . '/views/Siswa/show.php';

        $this->tutupLayoutAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT SISWA ADMIN
    |--------------------------------------------------------------------------
    */

    public function edit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        $idsiswa = (int) ($_GET['id'] ?? 0);

        if ($idsiswa <= 0) {
            $this->redirect('siswa&pesan=tidakditemukan');
        }

        $dataSiswa = $this->siswa->getById($idsiswa);

        if (!$dataSiswa) {
            $this->redirect('siswa&pesan=tidakditemukan');
        }

        $daftarUser = $this->user->getAkunSiswaTersedia($idsiswa);
        $daftarKelas = $this->kelas->getAll();

        $this->bukaLayoutAdmin();

        require BASE_PATH . '/views/Siswa/edit.php';

        $this->tutupLayoutAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SISWA ADMIN
    |--------------------------------------------------------------------------
    */

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('siswa');
        }

        $idsiswa = (int) (
            $_POST['idsiswa'] ??
            $_GET['id'] ??
            0
        );

        $iduser = (int) ($_POST['iduser'] ?? 0);
        $idkelas = (int) ($_POST['idkelas'] ?? 0);

        if (
            $idsiswa <= 0 ||
            $iduser <= 0 ||
            $idkelas <= 0
        ) {
            $this->redirect('siswa&pesan=gagal');
        }

        $dataSiswa = $this->siswa->getById($idsiswa);

        if (!$dataSiswa) {
            $this->redirect('siswa&pesan=tidakditemukan');
        }

        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'siswa'
        ) {
            $this->redirect('siswa&pesan=gagal');
        }

        $dataKelas = $this->kelas->getById($idkelas);

        if (!$dataKelas) {
            $this->redirect('siswa&pesan=gagal');
        }

        $siswaPemilikAkun = $this->siswa->getByUserId($iduser);

        if (
            $siswaPemilikAkun &&
            (int) $siswaPemilikAkun['idsiswa'] !== $idsiswa
        ) {
            $this->redirect('siswa&pesan=akun_digunakan');
        }

        $berhasil = $this->siswa->update($idsiswa, [
            'iduser' => $iduser,
            'idkelas' => $idkelas
        ]);

        $this->redirect(
            $berhasil
                ? 'siswa&pesan=editberhasil'
                : 'siswa&pesan=gagal'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS SISWA
    |--------------------------------------------------------------------------
    */

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('siswa');
        }

        $idsiswa = (int) ($_POST['idsiswa'] ?? 0);

        if ($idsiswa <= 0) {
            $this->redirect('siswa&pesan=gagal');
        }

        $berhasil = $this->siswa->delete($idsiswa);

        $this->redirect(
            $berhasil
                ? 'siswa&pesan=hapusberhasil'
                : 'siswa&pesan=gagal'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL SISWA
    |--------------------------------------------------------------------------
    */

    public function profilsiswa(): void
    {
        $this->mulaiSession();

        if (!$this->akunSiswaAktif()) {
            $this->redirect('home');
        }

        $iduser = (int) ($_SESSION['iduser'] ?? 0);

        if ($iduser <= 0) {
            $this->redirect('loginuser');
        }

        $dataSiswa = $this->siswa->getByUserId($iduser);

        if (!$dataSiswa) {
            $this->redirect('dashboardsiswa&pesan=tidakditemukan');
        }

        $dataUser = $this->user->getById($iduser);

        if (!$dataUser) {
            $this->redirect('loginuser');
        }

        $dataProfil = array_merge($dataSiswa, $dataUser);

        $this->tampilkanLayoutProfil(
            '/views/Profil/siswa.php',
            'Profil Siswa',
            'Informasi akun siswa IzinLink.',
            [
                'dataUser' => $dataUser,
                'dataSiswa' => $dataSiswa,
                'dataProfil' => $dataProfil
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PROFIL SISWA
    |--------------------------------------------------------------------------
    */

    public function editprofilsiswa(): void
    {
        $this->mulaiSession();

        if (!$this->akunSiswaAktif()) {
            $this->redirect('home');
        }

        $iduser = (int) ($_SESSION['iduser'] ?? 0);

        if ($iduser <= 0) {
            $this->redirect('loginuser');
        }

        $dataUser = $this->user->getById($iduser);
        $dataSiswa = $this->siswa->getByUserId($iduser);

        if (!$dataUser || !$dataSiswa) {
            $this->redirect('profilsiswa&pesan=tidakditemukan');
        }

        $dataProfil = array_merge($dataSiswa, $dataUser);
        $pesan = $_GET['pesan'] ?? '';

        $this->tampilkanLayoutProfil(
            '/views/Profil/edit.php',
            'Edit Profil Siswa',
            'Perbarui informasi akun siswa IzinLink.',
            [
                'dataUser' => $dataUser,
                'dataSiswa' => $dataSiswa,
                'dataProfil' => $dataProfil,
                'pesan' => $pesan
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFIL SISWA
    |--------------------------------------------------------------------------
    */

    public function updateprofilsiswa(): void
    {
        $this->mulaiSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('editprofilsiswa');
        }

        if (!$this->akunSiswaAktif()) {
            http_response_code(403);
            exit('Akses ditolak.');
        }

        $iduser = (int) ($_SESSION['iduser'] ?? 0);

        if ($iduser <= 0) {
            $this->redirect('loginuser');
        }

        $dataUser = $this->user->getById($iduser);
        $dataSiswa = $this->siswa->getByUserId($iduser);

        if (!$dataUser || !$dataSiswa) {
            $this->redirect('profilsiswa&pesan=tidakditemukan');
        }

        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $username === '') {
            $this->redirect('editprofilsiswa&pesan=kosong');
        }

        if ($password !== '' && strlen($password) < 6) {
            $this->redirect('editprofilsiswa&pesan=password');
        }

        $usernameLama = $this->user->getByUsername($username);

        if (
            $usernameLama &&
            (int) $usernameLama['iduser'] !== $iduser
        ) {
            $this->redirect('editprofilsiswa&pesan=username');
        }

        $fotoBaru = $dataUser['foto'] ?? '';

        if (
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $this->redirect('editprofilsiswa&pesan=fotogagal');
            }

            $fileFoto = $_FILES['foto'];

            if ($fileFoto['size'] > 2 * 1024 * 1024) {
                $this->redirect('editprofilsiswa&pesan=fotobesar');
            }

            $tmpFoto = $fileFoto['tmp_name'];

            if (!is_uploaded_file($tmpFoto)) {
                $this->redirect('editprofilsiswa&pesan=fotogagal');
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpFoto);

            $daftarFormat = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($daftarFormat[$mime]) ||
                @getimagesize($tmpFoto) === false
            ) {
                $this->redirect('editprofilsiswa&pesan=formatfoto');
            }

            $folderFoto = BASE_PATH . '/assets/images/siswa';

            if (
                !is_dir($folderFoto) &&
                !mkdir($folderFoto, 0775, true)
            ) {
                $this->redirect('editprofilsiswa&pesan=fotogagal');
            }

            $namaFile = 'siswa_' . $iduser . '_' .
                bin2hex(random_bytes(8)) . '.' .
                $daftarFormat[$mime];

            $tujuanFoto = $folderFoto . '/' . $namaFile;

            if (!move_uploaded_file($tmpFoto, $tujuanFoto)) {
                $this->redirect('editprofilsiswa&pesan=fotogagal');
            }

            $fotoBaru = 'assets/images/siswa/' . $namaFile;
        }

        $berhasil = $this->user->update($iduser, [
            'nama' => $nama,
            'username' => $username,
            'role' => 'siswa',
            'nohp' => $nohp,
            'alamat' => $alamat,
            'foto' => $fotoBaru
        ]);

        if (!$berhasil) {
            $this->redirect('editprofilsiswa&pesan=gagal');
        }

        if ($password !== '') {
            $berhasilPassword = $this->user->updatePassword(
                $iduser,
                $password
            );

            if (!$berhasilPassword) {
                $this->redirect('editprofilsiswa&pesan=gagal');
            }
        }

        $_SESSION['nama'] = $nama;
        $_SESSION['namauser'] = $nama;
        $_SESSION['nama_lengkap'] = $nama;
        $_SESSION['namasiswa'] = $nama;
        $_SESSION['username'] = $username;
        $_SESSION['foto'] = $fotoBaru;

        $this->redirect('profilsiswa&pesan=berhasil');
    }
}
