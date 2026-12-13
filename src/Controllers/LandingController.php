<?php

namespace App\Controllers;

class LandingController
{
    public function __construct()
    {
    }

    // Menampilkan halaman beranda
    public function home(): void
    {
        require BASE_PATH . '/views/Landing/home.php';
    }

    // Menampilkan halaman tentang
    public function tentang(): void
    {
        require BASE_PATH . '/views/Landing/tentang.php';
    }

    // Menampilkan halaman kontak
    public function kontak(): void
    {
        require BASE_PATH . '/views/Landing/kontak.php';
    }

    // Menampilkan halaman daftar isi
    public function daftarisi(): void
    {
        require BASE_PATH . '/views/Landing/daftarisi.php';
    }
}
