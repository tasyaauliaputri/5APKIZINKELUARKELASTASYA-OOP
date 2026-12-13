
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

<?php require BASE_PATH . '/views/component/tamu/navbar.php'; ?>

<style>
/* =========================================
   HALAMAN TENTANG IZINLINK
========================================= */

.tentang-page {
    background: #fffafd;
    color: #39313a;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.tentang-page * {
    box-sizing: border-box;
}

/* HERO */

.tentang-hero {
    position: relative;
    padding: 85px 20px 90px;
    text-align: center;
    background: linear-gradient(135deg, #fff0f6, #fffafd, #fff5f9);
}

.tentang-hero-content {
    max-width: 850px;
    margin: auto;
}

.tentang-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 19px;
    margin-bottom: 22px;
    color: #c65380;
    background: #ffe5ef;
    border: 1px solid #f9d3e2;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
}

.tentang-hero h1 {
    margin: 0 0 20px;
    color: #39313a;
    font-size: clamp(34px, 5vw, 49px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1.5px;
}

.tentang-hero h1 span {
    color: #d95791;
}

.tentang-hero p {
    max-width: 720px;
    margin: auto;
    color: #77717a;
    font-size: 16px;
    line-height: 1.9;
}

/* SECTION UMUM */

.tentang-section {
    padding: 75px 0;
}

.tentang-container {
    max-width: 1160px;
    margin: auto;
    padding: 0 22px;
}

.tentang-heading {
    color: #39313a;
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 800;
    line-height: 1.3;
    margin-bottom: 20px;
}

.tentang-text {
    color: #77717a;
    font-size: 15px;
    line-height: 1.9;
    margin-bottom: 16px;
}

.tentang-subtitle {
    color: #d95791;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 12px;
    display: block;
}

/* PENJELASAN */

.tentang-intro {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 55px;
}

.tentang-intro-text {
    padding-right: 10px;
}

.tentang-info-box {
    padding: 35px;
    background: #fff;
    border: 1px solid #f4dce7;
    border-radius: 24px;
    box-shadow: 0 12px 35px rgba(190, 91, 135, .07);
}

.tentang-info-box h3 {
    color: #39313a;
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 30px;
}

/* ALUR */

.alur-item {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 17px;
    padding-bottom: 25px;
}

.alur-item:last-child {
    padding-bottom: 0;
}

.alur-item:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 19px;
    top: 42px;
    width: 2px;
    height: calc(100% - 42px);
    background: #f3c9da;
}

.alur-nomor {
    position: relative;
    z-index: 1;
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    background: #d95791;
    border-radius: 50%;
    font-size: 15px;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(217, 87, 145, .2);
}

.alur-keterangan {
    padding-top: 2px;
}

.alur-keterangan h6 {
    color: #39313a;
    font-size: 15px;
    font-weight: 800;
    margin-bottom: 7px;
}

.alur-keterangan p {
    color: #817982;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* KEUNGGULAN */

.tentang-fitur-section {
    background: linear-gradient(180deg, #fff5f9, #fffafd);
}

.tentang-section-heading {
    max-width: 650px;
    margin: 0 auto 45px;
    text-align: center;
}

.tentang-section-heading p {
    color: #817982;
    font-size: 15px;
    line-height: 1.8;
}

.tentang-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 23px;
}

.tentang-card {
    height: 100%;
    min-height: 215px;
    padding: 29px;
    background: white;
    border: 1px solid #f3dce7;
    border-radius: 20px;
    box-shadow: 0 7px 25px rgba(150, 70, 110, .045);
    transition: .25s ease;
}

.tentang-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(150, 70, 110, .10);
    border-color: #edb8ce;
}

.tentang-icon {
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 21px;
    color: #d95791;
    background: #fff0f6;
    border-radius: 16px;
    font-size: 24px;
}

.tentang-card h5 {
    color: #39313a;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 11px;
}

.tentang-card p {
    color: #817982;
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* CTA */

.tentang-cta-section {
    padding: 75px 22px;
    background: #fffafd;
}

.tentang-cta {
    max-width: 1100px;
    margin: auto;
    padding: 55px 25px;
    color: white;
    text-align: center;
    background: linear-gradient(135deg, #d95791, #c65380);
    border-radius: 25px;
    box-shadow: 0 12px 30px rgba(217, 87, 145, .16);
}

.tentang-cta h2 {
    font-size: clamp(24px, 4vw, 32px);
    font-weight: 800;
    margin-bottom: 15px;
}

.tentang-cta p {
    max-width: 620px;
    margin: 0 auto 25px;
    color: rgba(255,255,255,.93);
    font-size: 15px;
    line-height: 1.8;
}

.tentang-cta .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 27px;
    color: #c65380;
    background: white;
    border: none;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    transition: .25s;
}

.tentang-cta .btn:hover {
    color: #c65380;
    background: #fff0f6;
    transform: translateY(-3px);
}

/* RESPONSIVE TABLET */

@media (max-width: 900px) {
    .tentang-intro {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .tentang-intro-text {
        padding-right: 0;
    }

    .tentang-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* RESPONSIVE HP */

@media (max-width: 576px) {
    .tentang-hero {
        padding: 60px 20px;
    }

    .tentang-hero h1 {
        font-size: 34px;
    }

    .tentang-hero p {
        font-size: 14px;
    }

    .tentang-section {
        padding: 55px 0;
    }

    .tentang-container {
        padding: 0 18px;
    }

    .tentang-info-box {
        padding: 23px 19px;
        border-radius: 18px;
    }

    .tentang-info-box h3 {
        font-size: 19px;
    }

    .tentang-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .tentang-card {
        min-height: auto;
        padding: 24px;
    }

    .tentang-section-heading {
        margin-bottom: 30px;
    }

    .tentang-cta-section {
        padding: 55px 18px;
    }

    .tentang-cta {
        padding: 40px 20px;
        border-radius: 20px;
    }

    .alur-item {
        gap: 13px;
    }
}
</style>

<div class="tentang-page">

    <!-- HERO -->
    <section class="tentang-hero">
        <div class="tentang-hero-content">

            <span class="tentang-label">
                <i class="bi bi-heart-fill"></i>
                Tentang Aplikasi
            </span>

            <h1>
                Mengenal <span>IzinLink</span>
            </h1>

            <p>
                IzinLink merupakan Sistem Informasi Izin Keluar Kelas
                yang dirancang untuk membantu sekolah mengelola pengajuan
                izin siswa secara lebih mudah, tertib, dan terorganisir.
            </p>

        </div>
    </section>

    <!-- PENJELASAN DAN ALUR -->
    <section class="tentang-section">
        <div class="tentang-container">

            <div class="tentang-intro">

                <div class="tentang-intro-text">

                    <span class="tentang-subtitle">
                        Mengenal IzinLink
                    </span>

                    <h2 class="tentang-heading">
                        Pengelolaan Izin Kelas dalam Satu Sistem
                    </h2>

                    <p class="tentang-text">
                        Proses izin keluar kelas merupakan salah satu
                        kegiatan yang membutuhkan pencatatan dan pengawasan
                        di lingkungan sekolah.
                    </p>

                    <p class="tentang-text">
                        Melalui IzinLink, siswa dapat mengajukan izin,
                        guru dapat memeriksa serta memberikan keputusan,
                        dan administrator dapat mengelola data yang diperlukan.
                    </p>

                    <p class="tentang-text">
                        Dengan demikian, informasi pengajuan dan riwayat izin
                        dapat dikelola melalui satu aplikasi.
                    </p>

                </div>

                <!-- ALUR PENGGUNAAN -->
                <div class="tentang-info-box">

                    <h3>
                        <i class="bi bi-diagram-3 me-2"
                           style="color:#d95791;"></i>
                        Alur Penggunaan IzinLink
                    </h3>

                    <div class="alur-item">
                        <div class="alur-nomor">1</div>
                        <div class="alur-keterangan">
                            <h6>Siswa Mengajukan Izin</h6>
                            <p>
                                Siswa masuk ke aplikasi dan mengisi
                                tujuan serta alasan izin keluar kelas.
                            </p>
                        </div>
                    </div>

                    <div class="alur-item">
                        <div class="alur-nomor">2</div>
                        <div class="alur-keterangan">
                            <h6>Guru Memeriksa Pengajuan</h6>
                            <p>
                                Guru memeriksa informasi pengajuan
                                yang dikirimkan oleh siswa.
                            </p>
                        </div>
                    </div>

                    <div class="alur-item">
                        <div class="alur-nomor">3</div>
                        <div class="alur-keterangan">
                            <h6>Keputusan Izin</h6>
                            <p>
                                Guru memberikan keputusan berupa
                                persetujuan atau penolakan.
                            </p>
                        </div>
                    </div>

                    <div class="alur-item">
                        <div class="alur-nomor">4</div>
                        <div class="alur-keterangan">
                            <h6>Riwayat Tersimpan</h6>
                            <p>
                                Informasi pengajuan dapat dilihat
                                kembali melalui riwayat izin.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- KEUNGGULAN APLIKASI -->
    <section class="tentang-section tentang-fitur-section">
        <div class="tentang-container">

            <div class="tentang-section-heading">

                <span class="tentang-label">
                    <i class="bi bi-stars"></i>
                    Keunggulan Aplikasi
                </span>

                <h2 class="tentang-heading">
                    Apa Saja yang Bisa Dilakukan?
                </h2>

                <p>
                    Beberapa fungsi utama yang tersedia untuk mendukung
                    pengelolaan izin keluar kelas melalui aplikasi IzinLink.
                </p>

            </div>

            <div class="tentang-grid">

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-send"></i>
                    </div>
                    <h5>Pengajuan Izin</h5>
                    <p>
                        Memudahkan siswa mengirimkan pengajuan izin
                        keluar kelas melalui aplikasi.
                    </p>
                </div>

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h5>Persetujuan Guru</h5>
                    <p>
                        Membantu guru memeriksa pengajuan dan
                        menentukan status izin siswa.
                    </p>
                </div>

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5>Riwayat Pengajuan</h5>
                    <p>
                        Menyimpan informasi pengajuan sehingga
                        riwayat izin dapat diperiksa kembali.
                    </p>
                </div>

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Pengelolaan Pengguna</h5>
                    <p>
                        Membantu administrator mengelola akun
                        pengguna sesuai perannya.
                    </p>
                </div>

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5>Data Siswa dan Kelas</h5>
                    <p>
                        Mengelola informasi siswa dan kelas
                        yang digunakan dalam aplikasi.
                    </p>
                </div>

                <div class="tentang-card">
                    <div class="tentang-icon">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>
                    <h5>Laporan Izin</h5>
                    <p>
                        Menyediakan laporan pengajuan izin
                        berdasarkan periode tertentu.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- AJAKAN MASUK -->
    <section class="tentang-cta-section">
        <div class="tentang-cta">

            <h2>Gunakan IzinLink dengan Mudah</h2>

            <p>
                Masuk ke aplikasi untuk mulai menggunakan layanan
                pengelolaan izin keluar kelas di SMKN 1 Karang Baru.
            </p>

            <a href="<?= $baseUrl ?>/index.php?halaman=loginuser"
               class="btn">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk ke Aplikasi
            </a>

        </div>
    </section>

</div>

<?php require BASE_PATH . '/views/component/tamu/footer.php'; ?>
