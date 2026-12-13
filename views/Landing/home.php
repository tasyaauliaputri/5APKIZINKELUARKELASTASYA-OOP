<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IzinLink | SMKN 1 Karang Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --pink: #d95791;
            --pink-dark: #bd427c;
            --pink-light: #fff0f6;
            --dark: #39313a;
            --gray: #817982;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 105px;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            background: #fff;
            overflow-x: hidden;
        }

        /* HERO */
        .home-hero {
            position: relative;
            min-height: 610px;
            padding: 65px 7%;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 15%, #ffe3ef 0, transparent 28%),
                radial-gradient(circle at 5% 95%, #fff0f6 0, transparent 35%),
                #fffafd;
        }

        .hero-content {
            max-width: 530px;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 17px;
            background: #ffe8f1;
            color: var(--pink-dark);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 23px;
        }

        .home-hero h1 {
            font-size: clamp(36px, 4vw, 51px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .home-hero h1 span {
            color: var(--pink);
        }

        .hero-description {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.9;
            max-width: 490px;
            margin-bottom: 28px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-primary-pink,
        .btn-outline-pink {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 22px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .btn-primary-pink {
            background: var(--pink);
            color: white;
            box-shadow: 0 8px 22px rgba(217,87,145,.22);
        }

        .btn-primary-pink:hover {
            background: var(--pink-dark);
            color: white;
            transform: translateY(-3px);
        }

        .btn-outline-pink {
            background: white;
            border: 1px solid #eadde4;
            color: var(--dark);
        }

        .btn-outline-pink:hover {
            border-color: var(--pink);
            color: var(--pink);
        }

        .hero-note {
            margin-top: 27px;
            color: #898899;
            font-size: 11px;
        }

        .hero-note i {
            color: #37b48a;
            margin-right: 5px;
        }

        /* DASHBOARD */
        .visual-area {
            position: relative;
            padding: 25px 10px;
            max-width: 650px;
            margin-left: auto;
        }

        .dashboard {
            position: relative;
            z-index: 2;
            background: white;
            border: 1px solid #f1e8ed;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 25px 65px rgba(82,45,68,.13);
        }

        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 17px;
            border-bottom: 1px solid #f1edf0;
            margin-bottom: 18px;
        }

        .dash-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dash-logo {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: var(--pink-light);
            color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .dash-title {
            font-size: 13px;
            font-weight: 800;
        }

        .dash-subtitle {
            color: #999;
            font-size: 9px;
            margin-top: 3px;
        }

        .online {
            color: #31a77d;
            font-size: 10px;
            font-weight: 700;
        }

        .online span {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #36bb8a;
            border-radius: 50%;
            margin-right: 5px;
        }

        .stat-box {
            border: 1px solid #f2eaf0;
            border-radius: 12px;
            padding: 15px 13px;
            background: #fffafd;
            height: 100%;
        }

        .stat-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .icon-pink {
            background: #ffe7f1;
            color: #d95791;
        }

        .icon-blue {
            background: #e8f0ff;
            color: #6288d5;
        }

        .icon-green {
            background: #e3f8ef;
            color: #38ad85;
        }

        .stat-box small {
            color: #898899;
            font-size: 10px;
        }

        .stat-box h3 {
            font-size: 23px;
            font-weight: 800;
            margin: 5px 0 0;
        }

        .pink-number {
            color: var(--pink);
        }

        .blue-number {
            color: #6288d5;
        }

        .green-number {
            color: #38ad85;
        }

        .activity-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 22px 0 12px;
        }

        .activity-heading strong {
            font-size: 12px;
        }

        .activity-heading span {
            color: var(--pink);
            font-size: 9px;
            font-weight: 700;
        }

        .activity-row {
            display: grid;
            grid-template-columns: 1.2fr 1fr auto;
            gap: 8px;
            align-items: center;
            padding: 13px 5px;
            border-top: 1px solid #f2edf0;
            font-size: 10px;
        }

        .activity-row strong {
            font-weight: 700;
        }

        .activity-row .destination {
            color: #777789;
        }

        .status {
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .approved {
            color: #31976c;
            background: #e5f8ef;
        }

        .waiting {
            color: #c58b32;
            background: #fff2d9;
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            background: white;
            padding: 14px 17px;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(70,40,60,.13);
            border: 1px solid #f5e9ef;
        }

        .floating-card small {
            display: block;
            color: #888;
            font-size: 9px;
        }

        .floating-card strong {
            display: block;
            font-size: 12px;
            margin-top: 5px;
        }

        .floating-one {
            top: 0;
            right: -5px;
        }

        .floating-two {
            bottom: 0;
            left: -12px;
        }

        /* KEUNGGULAN */
        .trust-section {
            padding: 30px 7%;
            background: white;
            border-bottom: 1px solid #f6edf1;
        }

        .trust-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 35px;
            flex-wrap: wrap;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #777789;
            font-size: 11px;
            font-weight: 600;
        }

        .trust-item i {
            color: var(--pink);
            font-size: 20px;
        }

        /* FITUR */
        #fitur {
            scroll-margin-top: 100px;
        }

        .home-features {
            padding: 85px 7%;
            background: #fffafd;
        }

        .section-label {
            color: var(--pink);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 12px 0;
        }

        .section-description {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.8;
            max-width: 540px;
            margin: auto;
        }

        .feature-card {
            height: 100%;
            background: white;
            padding: 27px 23px;
            border: 1px solid #f3e7ed;
            border-radius: 15px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            border-color: #edb5ce;
            box-shadow: 0 17px 35px rgba(100,50,80,.08);
        }

        .feature-icon {
            width: 51px;
            height: 51px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            background: var(--pink-light);
            color: var(--pink);
            font-size: 22px;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--gray);
            font-size: 11px;
            line-height: 1.9;
            margin: 0;
        }

        /* VISI DAN MISI */
        #visi-misi {
            scroll-margin-top: 100px;
        }

        .vision-mission {
            padding: 80px 7%;
            background: #fff;
        }

        .vision-card {
            height: 100%;
            padding: 32px 28px;
            background: #fffafd;
            border: 1px solid #f3e2eb;
            border-radius: 17px;
            box-shadow: 0 12px 30px rgba(100, 50, 80, .05);
        }

        .vision-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 19px;
            border-radius: 14px;
            background: #ffe8f1;
            color: var(--pink);
            font-size: 23px;
        }

        .vision-card h3 {
            margin-bottom: 15px;
            color: var(--dark);
            font-size: 21px;
            font-weight: 800;
        }

        .vision-card p {
            margin: 0;
            color: var(--gray);
            font-size: 12px;
            line-height: 2;
        }

        .mission-list {
            display: grid;
            gap: 13px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .mission-list li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: var(--gray);
            font-size: 12px;
            line-height: 1.8;
        }

        .mission-list i {
            flex: 0 0 auto;
            margin-top: 2px;
            color: var(--pink);
            font-size: 15px;
        }

        /* AJAKAN */
        .cta-section {
            padding: 15px 7% 80px;
            background: #fffafd;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 58px 25px;
            text-align: center;
            border-radius: 20px;
            background: linear-gradient(120deg, #cf4f89, #e77eaa);
            color: white;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
        }

        .cta-box::before {
            top: -100px;
            left: -60px;
        }

        .cta-box::after {
            bottom: -130px;
            right: -40px;
        }

        .cta-box h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .cta-box p {
            font-size: 12px;
            opacity: .9;
            margin-bottom: 23px;
            position: relative;
            z-index: 1;
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: var(--pink-dark);
            text-decoration: none;
            padding: 13px 24px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            position: relative;
            z-index: 1;
            transition: .3s;
        }

        .cta-button:hover {
            background: #fff0f6;
            color: var(--pink-dark);
            transform: translateY(-3px);
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .home-hero {
                padding: 60px 6%;
            }

            .hero-content {
                max-width: 650px;
            }

            .visual-area {
                margin: 45px auto 0;
            }
        }

        @media (max-width: 576px) {
            .home-hero {
                padding: 45px 6%;
                min-height: auto;
            }

            .home-hero h1 {
                font-size: 36px;
                letter-spacing: -1.4px;
            }

            .hero-description {
                font-size: 12px;
            }

            .hero-actions {
                gap: 9px;
            }

            .btn-primary-pink,
            .btn-outline-pink {
                padding: 12px 15px;
                font-size: 10px;
            }

            .visual-area {
                padding: 20px 4px;
            }

            .dashboard {
                padding: 13px;
            }

            .stat-box {
                padding: 10px 8px;
            }

            .stat-box h3 {
                font-size: 18px;
            }

            .stat-box small {
                font-size: 8px;
            }

            .activity-row {
                font-size: 8px;
            }

            .status {
                font-size: 8px;
                padding: 5px 6px;
            }

            .floating-card {
                padding: 10px;
            }

            .floating-card strong {
                font-size: 10px;
            }

            .trust-content {
                gap: 17px;
                justify-content: flex-start;
            }

            .home-features {
                padding: 60px 6%;
            }

            .section-title {
                font-size: 25px;
            }

            .vision-mission {
                padding: 60px 6%;
            }

            .vision-card {
                padding: 25px 20px;
            }

            .cta-box {
                padding: 45px 18px;
            }

            .cta-box h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR BERSAMA -->
<?php require BASE_PATH . '/views/component/tamu/navbar.php'; ?>

<!-- HERO -->
<section class="home-hero">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <div class="hero-content">

                    <div class="hero-label">
                        <i class="bi bi-stars"></i>
                        SISTEM INFORMASI SEKOLAH
                    </div>

                    <h1>
                        Izin Keluar Kelas,
                        <span>Lebih Mudah dan Teratur.</span>
                    </h1>

                    <p class="hero-description">
                        Kenalkan cara baru mengelola izin keluar kelas.
                        IzinLink membantu siswa mengajukan izin secara
                        praktis dan memudahkan guru memantau setiap
                        pengajuan dalam satu sistem.
                    </p>

                    <div class="hero-actions">
                        <a href="<?= $baseUrl ?>/index.php?halaman=loginuser"
                           class="btn-primary-pink">
                            Mulai Sekarang
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="<?= $baseUrl ?>/index.php?halaman=home#fitur"
                           class="btn-outline-pink">
                            <i class="bi bi-grid"></i>
                            Lihat Fitur
                        </a>
                    </div>

                    <div class="hero-note">
                        <i class="bi bi-check-circle-fill"></i>
                        Praktis, teratur, dan mudah digunakan.
                    </div>

                </div>
            </div>

            <!-- DASHBOARD -->
            <div class="col-lg-6">
                <div class="visual-area">

                    <div class="dashboard">

                        <div class="dash-header">

                            <div class="dash-brand">
                                <div class="dash-logo">
                                    <i class="bi bi-journal-check"></i>
                                </div>

                                <div>
                                    <div class="dash-title">
                                        Dashboard IzinLink
                                    </div>

                                    <div class="dash-subtitle">
                                        Sistem Informasi Izin Keluar Kelas
                                    </div>
                                </div>
                            </div>

                            <div class="online">
                                <span></span> Sistem Aktif
                            </div>

                        </div>

                        <div class="row g-2">

                            <div class="col-4">
                                <div class="stat-box">
                                    <div class="stat-icon icon-pink">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <small>Total Izin</small>
                                    <h3 class="pink-number">24</h3>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="stat-box">
                                    <div class="stat-icon icon-blue">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <small>Menunggu</small>
                                    <h3 class="blue-number">08</h3>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="stat-box">
                                    <div class="stat-icon icon-green">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <small>Disetujui</small>
                                    <h3 class="green-number">16</h3>
                                </div>
                            </div>

                        </div>

                        <div class="activity-heading">
                            <strong>Pengajuan Izin Terbaru</strong>
                            <span>LIHAT AKTIVITAS</span>
                        </div>

                        <div class="activity-row">
                            <strong>Nama Siswa</strong>
                            <span class="destination">Tujuan</span>
                            <span>Status</span>
                        </div>

                        <div class="activity-row">
                            <strong>Andi</strong>
                            <span class="destination">UKS</span>
                            <span class="status approved">Disetujui</span>
                        </div>

                        <div class="activity-row">
                            <strong>Siti</strong>
                            <span class="destination">Perpustakaan</span>
                            <span class="status waiting">Menunggu</span>
                        </div>

                        <div class="activity-row">
                            <strong>Rina</strong>
                            <span class="destination">Toilet</span>
                            <span class="status approved">Disetujui</span>
                        </div>

                    </div>

                    <div class="floating-card floating-one">
                        <small>
                            <i class="bi bi-stars" style="color:#d95791"></i>
                            Pengelolaan izin
                        </small>
                        <strong>Lebih praktis!</strong>
                    </div>

                    <div class="floating-card floating-two">
                        <small>
                            <i class="bi bi-shield-check" style="color:#38ad85"></i>
                            Sistem teratur
                        </small>
                        <strong>Data lebih tertata</strong>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="trust-section">
    <div class="trust-content">

        <div class="trust-item">
            <i class="bi bi-pencil-square"></i>
            Pengajuan Mudah
        </div>

        <div class="trust-item">
            <i class="bi bi-person-check"></i>
            Persetujuan Guru
        </div>

        <div class="trust-item">
            <i class="bi bi-clock-history"></i>
            Riwayat Tersimpan
        </div>

        <div class="trust-item">
            <i class="bi bi-bar-chart"></i>
            Laporan Teratur
        </div>

    </div>
</section>

<!-- FITUR -->
<section class="home-features" id="fitur">
    <div class="container-fluid">

        <div class="text-center mb-5">
            <div class="section-label">FITUR IZINLINK</div>

            <h2 class="section-title">
                Semua Kebutuhan Izin dalam Satu Sistem
            </h2>

            <p class="section-description">
                Dirancang untuk membantu siswa dan guru mengelola
                izin keluar kelas dengan lebih praktis dan teratur.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5>Pengajuan Izin</h5>
                    <p>
                        Siswa dapat mengajukan izin keluar kelas
                        dengan mengisi tujuan dan alasan izin.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h5>Persetujuan Guru</h5>
                    <p>
                        Guru dapat memeriksa pengajuan dan memberikan
                        keputusan persetujuan izin siswa.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h5>Riwayat Pengajuan</h5>
                    <p>
                        Siswa dapat melihat kembali riwayat
                        pengajuan izin yang pernah dilakukan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5>Laporan Izin</h5>
                    <p>
                        Membantu admin dan guru memantau serta
                        mengelola data pengajuan izin.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- VISI DAN MISI -->
<section class="vision-mission" id="visi-misi">
    <div class="container-fluid">

        <div class="text-center mb-5">
            <div class="section-label">ARAH DAN TUJUAN KAMI</div>
            <h2 class="section-title">Visi dan Misi IzinLink</h2>
            <p class="section-description">
                Komitmen IzinLink dalam mendukung pengelolaan izin keluar kelas
                yang lebih praktis, tertib, dan teratur di lingkungan sekolah.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-5">
                <div class="vision-card">
                    <div class="vision-icon">
                        <i class="bi bi-eye"></i>
                    </div>

                    <h3>Visi</h3>

                    <p>
                        Menjadi sistem informasi perizinan keluar kelas yang
                        praktis, efektif, dan terpercaya untuk mendukung
                        ketertiban serta kedisiplinan di lingkungan sekolah.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="vision-card">
                    <div class="vision-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <h3>Misi</h3>

                    <ul class="mission-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Mempermudah siswa dalam mengajukan izin keluar kelas secara digital.</span>
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Membantu guru memantau dan mengelola pengajuan izin siswa.</span>
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Mempercepat proses persetujuan izin secara terstruktur.</span>
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Menyediakan riwayat perizinan yang rapi dan mudah diakses.</span>
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Mendukung lingkungan sekolah yang tertib, aman, dan disiplin.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- AJAKAN MASUK -->
<section class="cta-section">
    <div class="cta-box">

        <h2>Mulai Pengelolaan Izin yang Lebih Mudah</h2>

        <p>
            IzinLink mendukung pengelolaan izin keluar kelas
            di SMKN 1 Karang Baru.
        </p>

        <a href="<?= $baseUrl ?>/index.php?halaman=loginuser"
           class="cta-button">
            Masuk ke IzinLink
            <i class="bi bi-arrow-right ms-1"></i>
        </a>

    </div>
</section>

<!-- FOOTER BERSAMA -->
<?php require BASE_PATH . '/views/component/tamu/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>