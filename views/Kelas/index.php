
<?php

$daftarKelas = isset($daftarKelas) && is_array($daftarKelas)
    ? $daftarKelas
    : [];

$cari = trim($_GET['cari'] ?? '');

$basePath = defined('BASE_PATH')
    ? BASE_PATH
    : dirname(__DIR__, 2);

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$hasilKelas = [];

foreach ($daftarKelas as $item) {
    $namaKelas = (string) ($item['namakelas'] ?? '');

    if ($cari === '' || stripos($namaKelas, $cari) !== false) {
        $hasilKelas[] = $item;
    }
}

?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

/* =========================================================
   LAYOUT UTAMA
========================================================= */

.kelas-layout {
    display: block;
    width: 100%;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    background: #fff8fb;
    font-family: 'Poppins', sans-serif;
    color: #49333f;
    box-sizing: border-box;
}

/* =========================================================
   SIDEBAR
========================================================= */

.kelas-layout > .izin-sidebar {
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

/* =========================================================
   KONTEN UTAMA LAPTOP
========================================================= */

.kelas-main {
    display: block;

    width: calc(100% - 255px);
    max-width: calc(100% - 255px);
    min-width: 0;

    min-height: 100vh;

    margin-left: 255px;
    margin-right: 0;
    padding: 0;

    overflow-x: hidden;
    background: #fff8fb;
    box-sizing: border-box;
}

/* =========================================================
   PEMBUNGKUS KONTEN
========================================================= */

.kelas-content {
    width: 100%;
    max-width: 1600px;
    min-width: 0;

    padding: 27px 30px;
    margin: 0 auto;

    box-sizing: border-box;
}

/* NAVBAR */

.kelas-content > .izin-navbar {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

/* =========================================================
   JUDUL HALAMAN
========================================================= */

.kelas-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;

    margin: 25px 0;
    flex-wrap: wrap;
}

.kelas-heading-info {
    min-width: 0;
}

.kelas-heading h2 {
    margin: 0 0 7px;
    color: #c4477f;
    font-size: 25px;
    font-weight: 800;
}

.kelas-heading p {
    margin: 0;
    color: #806b78;
    font-size: 12px;
    font-weight: 500;
}

/* TOMBOL TAMBAH */

.kelas-tambah {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    min-height: 43px;
    padding: 0 19px;

    color: white;
    background: #c4477f;

    border-radius: 9px;

    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;

    box-sizing: border-box;
    transition: .2s;
}

.kelas-tambah:hover {
    color: white;
    background: #a92f68;
}

/* =========================================================
   KARTU DAFTAR KELAS
========================================================= */

.kelas-card {
    width: 100%;
    min-width: 0;

    padding: 24px;
    margin-bottom: 22px;

    background: white;
    border: 1px solid #f0dce6;
    border-radius: 15px;

    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);

    box-sizing: border-box;
}

.kelas-card h3 {
    margin: 0 0 7px;
    color: #49333f;
    font-size: 17px;
    font-weight: 800;
}

.kelas-card-desc {
    margin: 0 0 20px;

    color: #806b78;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.7;
}

/* =========================================================
   FORM PENCARIAN
========================================================= */

.kelas-search {
    display: flex;
    align-items: center;
    gap: 10px;

    width: 100%;
    margin: 0 0 20px;

    box-sizing: border-box;
}

.kelas-search input {
    flex: 1 1 auto;

    width: 100%;
    min-width: 0;
    height: 43px;

    padding: 0 14px;

    color: #49333f;
    background: white;

    border: 1px solid #e8cbd9;
    border-radius: 9px;
    outline: none;

    font-family: inherit;
    font-size: 12px;
    font-weight: 500;

    box-sizing: border-box;
}

.kelas-search input:focus {
    border-color: #c4477f;
    box-shadow: 0 0 0 3px rgba(196, 71, 127, .08);
}

.kelas-search button,
.kelas-search a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    flex: 0 0 auto;

    height: 43px;
    padding: 0 18px;

    border: none;
    border-radius: 9px;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;

    box-sizing: border-box;
}

.kelas-search button {
    color: white;
    background: #c4477f;
}

.kelas-search button:hover {
    background: #a92f68;
}

.kelas-search a {
    color: #c4477f;
    background: #fff0f6;
}

/* =========================================================
   TABEL KELAS
========================================================= */

.kelas-table-wrapper {
    width: 100%;
    max-width: 100%;

    overflow-x: auto;

    border: 1px solid #f0dce6;
    border-radius: 10px;

    box-sizing: border-box;
}

.kelas-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.kelas-table th {
    padding: 15px;

    color: #a92f68;
    background: #fff0f6;

    font-size: 12px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.kelas-table td {
    padding: 14px 15px;

    color: #49333f;

    border-bottom: 1px solid #f2e4eb;

    font-size: 12px;
    font-weight: 700;
}

.kelas-table tbody tr:last-child td {
    border-bottom: none;
}

.kelas-table tbody tr:hover {
    background: #fffafd;
}

.kelas-table th:first-child,
.kelas-table td:first-child {
    width: 75px;
    text-align: center;
}

.kelas-table th:nth-child(2),
.kelas-table td:nth-child(2) {
    width: 130px;
}

.kelas-kosong {
    padding: 30px !important;
    text-align: center;
    color: #987c89 !important;
    font-weight: 600 !important;
}

/* =========================================================
   INFORMASI JUMLAH DATA
========================================================= */

.kelas-footer {
    margin-top: 17px;

    color: #806b78;
    font-size: 11px;
    font-weight: 600;
}

/* =========================================================
   FOOTER HALAMAN
========================================================= */

.kelas-footer-bawah {
    padding: 20px 5px;

    color: #806b78;
    text-align: center;

    font-size: 10px;
    font-weight: 500;
}

/* =========================================================
   LAPTOP KECIL
========================================================= */

@media (max-width: 1200px) and (min-width: 901px) {

    .kelas-content {
        padding: 22px 20px;
    }

    .kelas-card {
        padding: 20px;
    }
}

/* =========================================================
   TABLET DAN HP
========================================================= */

@media (max-width: 900px) {

    .kelas-layout {
        display: block;
        width: 100%;
        min-height: 100vh;
    }

    .kelas-layout > .izin-sidebar {
        position: fixed !important;

        top: 0 !important;
        left: 0 !important;

        width: 270px !important;
        min-width: 270px !important;
        max-width: 85vw !important;

        height: 100vh !important;
        height: 100dvh !important;

        z-index: 1100 !important;
    }

    .kelas-main {
        display: block;

        width: 100%;
        max-width: 100%;
        min-width: 0;

        min-height: 100vh;

        margin: 0;
        padding: 0;

        overflow-x: hidden;
    }

    .kelas-content {
        width: 100%;
        max-width: 100%;
        min-width: 0;

        padding: 70px 14px 15px;
        margin: 0;
    }

    .kelas-heading {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 14px;

        margin: 20px 0;
    }

    .kelas-heading h2 {
        font-size: 21px;
    }

    .kelas-heading p {
        font-size: 11px;
        line-height: 1.7;
    }

    .kelas-tambah {
        width: 100%;
        min-height: 43px;
    }

    .kelas-card {
        padding: 17px 14px;
        border-radius: 12px;
    }

    .kelas-card h3 {
        font-size: 15px;
    }

    .kelas-card-desc {
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .kelas-search {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 9px;
    }

    .kelas-search input,
    .kelas-search button,
    .kelas-search a {
        width: 100%;
        min-width: 0;
        height: 43px;
    }

    .kelas-table {
        min-width: 420px;
    }

    .kelas-table th,
    .kelas-table td {
        padding: 12px 10px;
        font-size: 11px;
    }

    .kelas-footer {
        font-size: 10px;
        line-height: 1.7;
    }

    .kelas-footer-bawah {
        padding: 18px 5px;
        font-size: 9px;
    }
}

/* =========================================================
   HP KECIL
========================================================= */

@media (max-width: 380px) {

    .kelas-content {
        padding-right: 10px;
        padding-left: 10px;
    }

    .kelas-card {
        padding: 14px 10px;
    }

    .kelas-heading h2 {
        font-size: 19px;
    }
}
</style>

<!-- =======================================================
     LAYOUT DATA KELAS
======================================================= -->

<div class="kelas-layout">

    <?php
    require $basePath . '/views/component/user/sidebar.php';
    ?>

    <main class="kelas-main">

        <div class="kelas-content">

            <?php
            require $basePath . '/views/component/user/navbar.php';
            ?>

            <!-- JUDUL HALAMAN -->

            <div class="kelas-heading">

                <div class="kelas-heading-info">

                    <h2>Data Kelas</h2>

                    <p>
                        Kelola dan lihat daftar kelas siswa.
                    </p>

                </div>

                <a
                    href="<?= $e($baseUrl) ?>/index.php?halaman=tambahkelas"
                    class="kelas-tambah"
                >
                    <i class="bi bi-plus-circle-fill"></i>
                    Tambah Kelas
                </a>

            </div>

            <!-- KARTU DAFTAR KELAS -->

            <section class="kelas-card">

                <h3>Daftar Kelas</h3>

                <p class="kelas-card-desc">
                    Daftar seluruh kelas yang terdaftar di IzinLink.
                </p>

                <!-- PENCARIAN -->

                <form
                    method="GET"
                    action="<?= $e($baseUrl) ?>/index.php"
                    class="kelas-search"
                >

                    <input
                        type="hidden"
                        name="halaman"
                        value="kelas"
                    >

                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari nama kelas..."
                        value="<?= $e($cari) ?>"
                    >

                    <button type="submit">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="<?= $e($baseUrl) ?>/index.php?halaman=kelas">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                </form>

                <!-- TABEL DATA -->

                <div class="kelas-table-wrapper">

                    <table class="kelas-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Kelas</th>
                                <th>Nama Kelas</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($hasilKelas)): ?>

                                <?php foreach ($hasilKelas as $nomor => $item): ?>

                                    <tr>

                                        <td>
                                            <?= $nomor + 1 ?>
                                        </td>

                                        <td>
                                            <?= $e($item['idkelas'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= $e($item['namakelas'] ?? '-') ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="3" class="kelas-kosong">
                                        Data kelas tidak ditemukan.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <!-- JUMLAH DATA -->

                <div class="kelas-footer">

                    Menampilkan <?= count($hasilKelas) ?>
                    dari <?= count($daftarKelas) ?> data kelas.

                </div>

            </section>

            <!-- FOOTER -->

            <footer class="kelas-footer-bawah">

                © <?= date('Y') ?> IzinLink — Sistem Informasi Izin Keluar Kelas

            </footer>

        </div>

    </main>

</div>
