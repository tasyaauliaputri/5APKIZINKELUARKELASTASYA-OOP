<?php

namespace App\Controllers;

use App\Models\User;
use mysqli;

class UserController
{
    private mysqli $db;
    private User $user;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->user = new User($db);
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN HALAMAN DENGAN LAYOUT BERSAMA
    |--------------------------------------------------------------------------
    */

    private function tampilkanHalaman(
        string $konten,
        string $judul,
        string $deskripsi,
        array $data = []
    ): void {

        // Memasukkan data agar dapat digunakan oleh halaman.
        extract($data, EXTR_SKIP);

        $kontenHalaman = BASE_PATH . $konten;
        $judulHalaman = $judul;
        $deskripsiHalaman = $deskripsi;

        require BASE_PATH . '/views/component/user/layout.php';
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN SELURUH DATA PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        $daftarUser = $this->user->getAll();

        if (!is_array($daftarUser)) {
            $daftarUser = [];
        }

        $this->tampilkanHalaman(
            '/views/User/index.php',
            'Data Pengguna',
            'Kelola akun pengguna IzinLink.',
            [
                'daftarUser' => $daftarUser
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN FORM TAMBAH PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function create(): void
    {
        $this->tampilkanHalaman(
            '/views/User/create.php',
            'Tambah Pengguna',
            'Tambahkan akun pengguna baru IzinLink.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN DATA PENGGUNA BARU
    |--------------------------------------------------------------------------
    */

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/index.php?halaman=user");
            exit;
        }

        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = strtolower(trim($_POST['role'] ?? ''));
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        $daftarRole = ['admin', 'guru', 'siswa'];

        if (
            $nama === '' ||
            $username === '' ||
            $password === '' ||
            !in_array($role, $daftarRole, true)
        ) {
            header("Location: " . BASE_URL . "/index.php?halaman=tambahuser&pesan=kosong");
            exit;
        }

        if (strlen($password) < 6) {
            header("Location: " . BASE_URL . "/index.php?halaman=tambahuser&pesan=password");
            exit;
        }

        if ($this->user->getByUsername($username)) {
            header("Location: " . BASE_URL . "/index.php?halaman=tambahuser&pesan=username");
            exit;
        }

        $berhasil = $this->user->create([
            'nama' => $nama,
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'nohp' => $nohp,
            'alamat' => $alamat,
            'foto' => null
        ]);

        if ($berhasil) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=tambahberhasil");
        } else {
            header("Location: " . BASE_URL . "/index.php?halaman=tambahuser&pesan=gagal");
        }

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DETAIL PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function show(): void
    {
        $iduser = (int) ($_GET['id'] ?? 0);

        $dataUser = $this->user->getById($iduser);

        if (!$dataUser) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=tidakditemukan");
            exit;
        }

        $this->tampilkanHalaman(
            '/views/User/show.php',
            'Detail Pengguna',
            'Informasi lengkap akun pengguna IzinLink.',
            [
                'dataUser' => $dataUser
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN FORM EDIT PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function edit(): void
    {
        $iduser = (int) ($_GET['id'] ?? 0);

        $dataUser = $this->user->getById($iduser);

        if (!$dataUser) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=tidakditemukan");
            exit;
        }

        $this->tampilkanHalaman(
            '/views/User/edit.php',
            'Edit Pengguna',
            'Perbarui informasi akun pengguna IzinLink.',
            [
                'dataUser' => $dataUser
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI DATA PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/index.php?halaman=user");
            exit;
        }

        $iduser = (int) ($_POST['iduser'] ?? 0);

        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $role = strtolower(trim($_POST['role'] ?? ''));
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        $daftarRole = ['admin', 'guru', 'siswa'];

        if (
            $iduser <= 0 ||
            $nama === '' ||
            $username === '' ||
            !in_array($role, $daftarRole, true)
        ) {
            header("Location: " . BASE_URL . "/index.php?halaman=edituser&id={$iduser}&pesan=kosong");
            exit;
        }

        $dataLama = $this->user->getById($iduser);

        if (!$dataLama) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=tidakditemukan");
            exit;
        }

        $pemilikUsername = $this->user->getByUsername($username);

        if (
            $pemilikUsername &&
            (int) $pemilikUsername['iduser'] !== $iduser
        ) {
            header("Location: " . BASE_URL . "/index.php?halaman=edituser&id={$iduser}&pesan=username");
            exit;
        }

        $passwordBaru = $_POST['password'] ?? '';

        if ($passwordBaru !== '' && strlen($passwordBaru) < 6) {
            header("Location: " . BASE_URL . "/index.php?halaman=edituser&id={$iduser}&pesan=password");
            exit;
        }

        $berhasil = $this->user->update($iduser, [
            'nama' => $nama,
            'username' => $username,
            'role' => $role,
            'nohp' => $nohp,
            'alamat' => $alamat,
            'foto' => $dataLama['foto'] ?? null
        ]);

        if ($berhasil) {

            if ($passwordBaru !== '') {
                $this->user->updatePassword(
                    $iduser,
                    password_hash($passwordBaru, PASSWORD_DEFAULT)
                );
            }

            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=editberhasil");

        } else {

            header("Location: " . BASE_URL . "/index.php?halaman=edituser&id={$iduser}&pesan=gagal");
        }

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/index.php?halaman=user");
            exit;
        }

        $iduser = (int) ($_POST['iduser'] ?? 0);

        if ($iduser <= 0) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=gagal");
            exit;
        }

        // Mencegah penghapusan akun sendiri.
        if (
            isset($_SESSION['iduser']) &&
            $iduser === (int) $_SESSION['iduser']
        ) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=akunsendiri");
            exit;
        }

        // Memastikan pengguna tersedia.
        $dataUser = $this->user->getById($iduser);

        if (!$dataUser) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=tidakditemukan");
            exit;
        }

        $berhasil = $this->user->delete($iduser);

        if ($berhasil) {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=hapusberhasil");
        } else {
            header("Location: " . BASE_URL . "/index.php?halaman=user&pesan=gagal");
        }

        exit;
    }
}
