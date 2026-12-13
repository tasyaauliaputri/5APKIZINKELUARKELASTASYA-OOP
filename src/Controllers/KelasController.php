<?php

namespace App\Controllers;

use App\Models\Kelas;
use mysqli;

class KelasController
{
    private mysqli $db;
    private Kelas $kelas;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->kelas = new Kelas($db);
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DATA KELAS
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        $daftarKelas = $this->kelas->getAll();

        $halaman = 'kelas';

        require BASE_PATH . '/views/Kelas/index.php';
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KELAS
    |--------------------------------------------------------------------------
    */

    public function create(): void
    {
        $halaman = 'tambahkelas';

        require BASE_PATH . '/views/Kelas/create.php';
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN KELAS
    |--------------------------------------------------------------------------
    */

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kelas');
        }

        $namakelas = trim($_POST['namakelas'] ?? '');

        if ($namakelas === '') {
            $this->redirect('tambahkelas', 'pesan=kosong');
        }

        $berhasil = $this->kelas->create([
            'namakelas' => $namakelas
        ]);

        if ($berhasil) {
            $this->redirect('kelas', 'pesan=tambahberhasil');
        }

        $this->redirect('tambahkelas', 'pesan=gagal');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL KELAS
    |--------------------------------------------------------------------------
    */

    public function show(): void
    {
        $idkelas = (int) ($_GET['id'] ?? 0);

        $dataKelas = $this->kelas->getById($idkelas);

        if (!$dataKelas) {
            $this->redirect('kelas', 'pesan=tidakditemukan');
        }

        $halaman = 'lihatkelas';

        require BASE_PATH . '/views/Kelas/show.php';
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT KELAS
    |--------------------------------------------------------------------------
    */

    public function edit(): void
    {
        $idkelas = (int) ($_GET['id'] ?? 0);

        $dataKelas = $this->kelas->getById($idkelas);

        if (!$dataKelas) {
            $this->redirect('kelas', 'pesan=tidakditemukan');
        }

        $halaman = 'editkelas';

        require BASE_PATH . '/views/Kelas/edit.php';
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE KELAS
    |--------------------------------------------------------------------------
    */

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kelas');
        }

        $idkelas = (int) ($_POST['idkelas'] ?? 0);
        $namakelas = trim($_POST['namakelas'] ?? '');

        if ($idkelas <= 0 || $namakelas === '') {
            $this->redirect('kelas', 'pesan=gagal');
        }

        if (!$this->kelas->getById($idkelas)) {
            $this->redirect('kelas', 'pesan=tidakditemukan');
        }

        $berhasil = $this->kelas->update($idkelas, [
            'namakelas' => $namakelas
        ]);

        if ($berhasil) {
            $this->redirect('kelas', 'pesan=editberhasil');
        }

        $this->redirect(
            'editkelas',
            'id=' . $idkelas . '&pesan=gagal'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS KELAS
    |--------------------------------------------------------------------------
    */

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kelas');
        }

        $idkelas = (int) ($_POST['idkelas'] ?? 0);

        if ($idkelas <= 0) {
            $this->redirect('kelas', 'pesan=gagal');
        }

        $berhasil = $this->kelas->delete($idkelas);

        if ($berhasil) {
            $this->redirect('kelas', 'pesan=hapusberhasil');
        }

        $this->redirect('kelas', 'pesan=gagal');
    }

    /*
    |--------------------------------------------------------------------------
    | FUNGSI REDIRECT
    |--------------------------------------------------------------------------
    */

    private function redirect(
        string $halaman,
        string $tambahan = ''
    ): void {
        $url = BASE_URL . '/index.php?halaman=' . $halaman;

        if ($tambahan !== '') {
            $url .= '&' . $tambahan;
        }

        header('Location: ' . $url);
        exit;
    }
}
