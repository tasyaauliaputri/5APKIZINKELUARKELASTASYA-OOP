
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?>

<style>
/* =========================================
   IZINLINK - ELEGANT FOOTER
========================================= */

.izin-footer {
    position: relative;
    overflow: hidden;
    background: #fffafd;
    color: #766b74;
    border-top: 1px solid #f5e1eb;
}

.izin-footer::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    top: -190px;
    right: 5%;
    border-radius: 50%;
    background: rgba(249, 190, 216, .17);
    pointer-events: none;
}

.izin-footer,
.izin-footer * {
    box-sizing: border-box;
}

.izin-footer-container {
    position: relative;
    max-width: 1160px;
    margin: auto;
    padding: 62px 24px 48px;
}

.izin-footer-grid {
    display: grid;
    grid-template-columns: 1.5fr .8fr 1fr;
    gap: 65px;
}

/* IDENTITAS */

.izin-footer-brand {
    display: inline-flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 20px;
    text-decoration: none;
}

.izin-footer-logo {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 5px;
    background: #fff0f6;
    border: 1px solid #f8dce8;
    border-radius: 19px;
    box-shadow: 0 5px 18px rgba(217, 87, 145, .10);
}

.izin-footer-logo svg {
    display: block;
    width: 100%;
    height: 100%;
}

.izin-footer-brand-name {
    color: #39313a;
    font-size: 31px;
    font-weight: 850;
    line-height: 1.1;
    letter-spacing: -1.2px;
}

.izin-footer-brand-name span {
    color: #d95791;
}

.izin-footer-brand-name small {
    display: block;
    margin-top: 7px;
    color: #a18b98;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.izin-footer-description {
    max-width: 370px;
    margin: 0 0 23px;
    color: #827782;
    font-size: 14px;
    line-height: 1.9;
}

.izin-footer-school {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    color: #c65380;
    background: #fff0f6;
    border: 1px solid #f6dce7;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 750;
}

.izin-footer-school-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    background: white;
    border-radius: 8px;
    font-size: 15px;
}

/* JUDUL KOLOM */

.izin-footer-heading {
    position: relative;
    margin: 8px 0 29px;
    color: #39313a;
    font-size: 16px;
    font-weight: 800;
}

.izin-footer-heading::after {
    content: "";
    position: absolute;
    bottom: -11px;
    left: 0;
    width: 35px;
    height: 3px;
    background: #d95791;
    border-radius: 5px;
}

/* NAVIGASI */

.izin-footer-links {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.izin-footer-links a {
    display: flex;
    align-items: center;
    gap: 11px;
    width: fit-content;
    color: #827782;
    font-size: 14px;
    text-decoration: none;
    transition: .25s ease;
}

.izin-footer-links a:hover {
    color: #d95791;
    transform: translateX(5px);
}

.izin-footer-link-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    color: #d95791;
    background: #fff0f6;
    border-radius: 9px;
    font-size: 15px;
}

/* INFORMASI */

.izin-footer-info {
    margin-bottom: 20px;
    color: #827782;
    font-size: 14px;
    line-height: 1.9;
}

.izin-footer-feature {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 14px;
    color: #766b74;
    font-size: 13px;
}

.izin-footer-check {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 23px;
    height: 23px;
    flex-shrink: 0;
    color: #d95791;
    background: #ffeaf3;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 900;
}

/* GARIS BAWAH */

.izin-footer-bottom {
    position: relative;
    background: #fff2f7;
    border-top: 1px solid #f5e1eb;
}

.izin-footer-bottom-inner {
    max-width: 1160px;
    margin: auto;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.izin-footer-copyright {
    margin: 0;
    color: #918591;
    font-size: 12px;
    line-height: 1.8;
}

.izin-footer-caption {
    color: #c65380;
    font-size: 12px;
    font-weight: 750;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .izin-footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .izin-footer-brand-column {
        grid-column: 1 / -1;
    }
}

@media (max-width: 576px) {
    .izin-footer-container {
        padding: 43px 22px 35px;
    }

    .izin-footer-grid {
        grid-template-columns: 1fr;
        gap: 33px;
    }

    .izin-footer-brand-column {
        grid-column: auto;
    }

    .izin-footer-brand-name {
        font-size: 27px;
    }

    .izin-footer-logo {
        width: 59px;
        height: 59px;
    }

    .izin-footer-bottom-inner {
        flex-direction: column;
        text-align: center;
        gap: 7px;
    }
}
</style>

<footer class="izin-footer">

    <div class="izin-footer-container">

        <div class="izin-footer-grid">

            <!-- IDENTITAS IZINLINK -->
            <div class="izin-footer-brand-column">

                <a href="<?= $baseUrl ?>/index.php?halaman=home"
                   class="izin-footer-brand">

                    <span class="izin-footer-logo">
                        <svg viewBox="0 0 64 64" fill="none"
                             xmlns="http://www.w3.org/2000/svg">

                            <path d="M13 17C13 14.8 14.8 13 17 13H39L51 25V51C51 53.2 49.2 55 47 55H17C14.8 55 13 53.2 13 51V17Z"
                                  fill="#FFF0F6"
                                  stroke="#D95791"
                                  stroke-width="3"
                                  stroke-linejoin="round"/>

                            <path d="M39 13V25H51"
                                  stroke="#D95791"
                                  stroke-width="3"
                                  stroke-linejoin="round"/>

                            <path d="M21 31H39M21 38H34"
                                  stroke="#D95791"
                                  stroke-width="3"
                                  stroke-linecap="round"/>

                            <circle cx="43" cy="45" r="10"
                                    fill="#D95791"/>

                            <path d="M38.5 45L42 48.5L48 41.5"
                                  stroke="white"
                                  stroke-width="2.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                            <path d="M9 12L29 4L49 12L29 20L9 12Z"
                                  fill="#D95791"/>

                            <path d="M17 16V23C24 28 34 28 41 23V16"
                                  stroke="#D95791"
                                  stroke-width="2.5"
                                  stroke-linecap="round"/>

                            <path d="M49 12V23"
                                  stroke="#D95791"
                                  stroke-width="2.5"
                                  stroke-linecap="round"/>

                            <circle cx="49" cy="25" r="2"
                                    fill="#D95791"/>

                            <path d="M5 30L6.5 34L10.5 35.5L6.5 37L5 41L3.5 37L0 35.5L3.5 34L5 30Z"
                                  fill="#F18BB8"/>

                            <path d="M57 34L58 37L61 38L58 39L57 42L56 39L53 38L56 37L57 34Z"
                                  fill="#F18BB8"/>

                        </svg>
                    </span>

                    <span class="izin-footer-brand-name">
                        Izin<span>Link</span>
                        <small>SISTEM INFORMASI SEKOLAH</small>
                    </span>

                </a>

                <p class="izin-footer-description">
                    Sistem Informasi Izin Keluar Kelas yang membantu
                    proses pengajuan dan persetujuan izin siswa agar
                    lebih mudah, tertib, dan terorganisir.
                </p>

                <div class="izin-footer-school">
                    <span class="izin-footer-school-icon">✿</span>
                    SMKN 1 Karang Baru
                </div>

            </div>

            <!-- NAVIGASI -->
            <div>

                <h5 class="izin-footer-heading">Navigasi</h5>

                <div class="izin-footer-links">

                    <a href="<?= $baseUrl ?>/index.php?halaman=home">
                        <span class="izin-footer-link-icon">⌂</span>
                        Beranda
                    </a>

                    <a href="<?= $baseUrl ?>/index.php?halaman=tentang">
                        <span class="izin-footer-link-icon">♡</span>
                        Tentang Kami
                    </a>

                    <a href="<?= $baseUrl ?>/index.php?halaman=daftarisi">
                        <span class="izin-footer-link-icon">☷</span>
                        Daftar Isi
                    </a>

                    <a href="<?= $baseUrl ?>/index.php?halaman=kontak">
                        <span class="izin-footer-link-icon">✉</span>
                        Kontak
                    </a>

                </div>

            </div>

            <!-- INFORMASI -->
            <div>

                <h5 class="izin-footer-heading">
                    Informasi Aplikasi
                </h5>

                <p class="izin-footer-info">
                    IzinLink dirancang untuk mendukung pengelolaan
                    izin keluar kelas di lingkungan sekolah.
                </p>

                <div class="izin-footer-feature">
                    <span class="izin-footer-check">✓</span>
                    Pengelolaan izin lebih teratur
                </div>

                <div class="izin-footer-feature">
                    <span class="izin-footer-check">✓</span>
                    Riwayat pengajuan tersimpan
                </div>

                <div class="izin-footer-feature">
                    <span class="izin-footer-check">✓</span>
                    Proses persetujuan lebih mudah
                </div>

            </div>

        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="izin-footer-bottom">

        <div class="izin-footer-bottom-inner">

            <p class="izin-footer-copyright">
                &copy; <?= date('Y') ?> IzinLink.
                SMKN 1 Karang Baru. Semua Hak Dilindungi.
            </p>

            <span class="izin-footer-caption">
                Sistem Informasi Izin Keluar Kelas
            </span>

        </div>

    </div>

</footer>
