
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

function amanDaftarIsi($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>

<?php require BASE_PATH . '/views/component/tamu/navbar.php'; ?>

<style>
.daftarisi-page,
.daftarisi-page * {
    box-sizing: border-box;
}

.daftarisi-page {
    width: 100%;
    background: #fff8fb;
    color: #443843;
    font-family: Arial, Helvetica, sans-serif;
    overflow: hidden;
}

.daftarisi-hero {
    padding: 75px 20px 85px;
    text-align: center;
    background: linear-gradient(135deg, #fff0f6, #fffafd, #ffe8f1);
}

.daftarisi-label {
    display: inline-block;
    padding: 9px 18px;
    margin-bottom: 20px;
    border: 1px solid #f4c9da;
    border-radius: 30px;
    background: white;
    color: #c65380;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
}

.daftarisi-hero h1 {
    margin: 0 0 18px;
    color: #493440;
    font-size: clamp(32px, 5vw, 48px);
    font-weight: 800;
    line-height: 1.2;
}

.daftarisi-hero h1 span {
    color: #d95791;
}

.daftarisi-hero p {
    max-width: 650px;
    margin: auto;
    color: #81717d;
    font-size: 16px;
    line-height: 1.8;
}

.daftarisi-wrapper {
    max-width: 1200px;
    margin: auto;
    padding: 65px 25px 75px;
}

.daftarisi-heading {
    margin-bottom: 35px;
    text-align: center;
}

.daftarisi-heading h2 {
    margin: 0 0 12px;
    color: #493440;
    font-size: 29px;
    font-weight: 800;
}

.daftarisi-heading p {
    margin: 0;
    color: #8c7d87;
    font-size: 14px;
    line-height: 1.7;
}

.daftarisi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.daftarisi-card {
    display: flex;
    align-items: flex-start;
    gap: 17px;
    min-height: 155px;
    padding: 25px 22px;
    border: 1px solid #f4e0e9;
    border-radius: 19px;
    background: white;
    text-decoration: none;
    box-shadow: 0 7px 24px rgba(170, 90, 125, .055);
    transition: .25s ease;
}

.daftarisi-card:hover {
    transform: translateY(-5px);
    border-color: #e9a8c3;
    box-shadow: 0 13px 30px rgba(190, 91, 135, .12);
}

.daftarisi-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 49px;
    width: 49px;
    height: 49px;
    border-radius: 15px;
    background: #fff0f6;
    color: #d95791;
    font-size: 22px;
    font-weight: 800;
}

.daftarisi-card h3 {
    margin: 3px 0 9px;
    color: #493440;
    font-size: 16px;
    font-weight: 800;
}

.daftarisi-card p {
    margin: 0;
    color: #897c86;
    font-size: 13px;
    line-height: 1.7;
}

.daftarisi-card .daftarisi-arrow {
    display: inline-block;
    margin-top: 12px;
    color: #d95791;
    font-size: 12px;
    font-weight: 700;
}

.daftarisi-role-section {
    margin-top: 75px;
}

.daftarisi-role-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.daftarisi-role {
    padding: 30px 25px;
    border: 1px solid #f2dce6;
    border-radius: 20px;
    background: white;
    text-align: center;
    box-shadow: 0 7px 24px rgba(170, 90, 125, .05);
}

.daftarisi-role-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    margin: 0 auto 17px;
    border-radius: 18px;
    background: #fff0f6;
    color: #d95791;
    font-size: 25px;
    font-weight: 800;
}

.daftarisi-role h3 {
    margin: 0 0 12px;
    color: #493440;
    font-size: 19px;
    font-weight: 800;
}

.daftarisi-role p {
    margin: 0;
    color: #897c86;
    font-size: 13px;
    line-height: 1.8;
}

.daftarisi-cta {
    margin-top: 70px;
    padding: 45px 25px;
    border-radius: 24px;
    background: linear-gradient(135deg, #d95791, #c65380);
    text-align: center;
    color: white;
}

.daftarisi-cta h2 {
    margin: 0 0 13px;
    font-size: 27px;
    font-weight: 800;
}

.daftarisi-cta p {
    max-width: 600px;
    margin: 0 auto 25px;
    color: rgba(255,255,255,.9);
    font-size: 14px;
    line-height: 1.8;
}

.daftarisi-cta a {
    display: inline-block;
    padding: 13px 25px;
    border-radius: 30px;
    background: white;
    color: #c65380;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.daftarisi-cta a:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(80, 20, 50, .15);
}

@media (max-width: 900px) {
    .daftarisi-grid,
    .daftarisi-role-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .daftarisi-hero {
        padding: 55px 20px 60px;
    }

    .daftarisi-hero p {
        font-size: 14px;
    }

    .daftarisi-wrapper {
        padding: 45px 17px 55px;
    }

    .daftarisi-heading h2 {
        font-size: 24px;
    }

    .daftarisi-grid,
    .daftarisi-role-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .daftarisi-card {
        min-height: 130px;
        padding: 20px 17px;
    }

    .daftarisi-role-section {
        margin-top: 55px;
    }

    .daftarisi-cta {
        margin-top: 50px;
        padding: 35px 20px;
    }

    .daftarisi-cta h2 {
        font-size: 23px;
    }
}
</style>

<main class="daftarisi-page">

    <section class="daftarisi-hero">
        <span class="daftarisi-label">PANDUAN IZINLINK</span>

        <h1>Daftar Isi <span>IzinLink</span></h1>

        <p>
            Kenali berbagai halaman dan fitur yang tersedia di IzinLink.
            Semua informasi pengelolaan izin keluar kelas tersedia
            dalam satu sistem yang mudah digunakan.
        </p>
    </section>

    <section class="daftarisi-wrapper">

        <div class="daftarisi-heading">
            <h2>Menu Utama Aplikasi</h2>
            <p>Pilih halaman yang ingin kamu kunjungi.</p>
        </div>

        <div class="daftarisi-grid">

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=home">
                <span class="daftarisi-icon">⌂</span>
                <span>
                    <h3>Beranda</h3>
                    <p>Halaman utama untuk mengenal aplikasi IzinLink.</p>
                    <span class="daftarisi-arrow">Kunjungi halaman →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=tentang">
                <span class="daftarisi-icon">i</span>
                <span>
                    <h3>Tentang Kami</h3>
                    <p>Informasi mengenai tujuan dan fungsi aplikasi.</p>
                    <span class="daftarisi-arrow">Kunjungi halaman →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=loginuser">
                <span class="daftarisi-icon">↪</span>
                <span>
                    <h3>Login</h3>
                    <p>Masuk ke akun sesuai dengan hak akses pengguna.</p>
                    <span class="daftarisi-arrow">Masuk aplikasi →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=dashboard">
                <span class="daftarisi-icon">▦</span>
                <span>
                    <h3>Dashboard</h3>
                    <p>Halaman ringkasan informasi sesuai akun pengguna.</p>
                    <span class="daftarisi-arrow">Lihat dashboard →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=pengajuanizin">
                <span class="daftarisi-icon">✎</span>
                <span>
                    <h3>Pengajuan Izin</h3>
                    <p>Fitur untuk mengirim permohonan izin keluar kelas.</p>
                    <span class="daftarisi-arrow">Lihat fitur →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=riwayatpengajuan">
                <span class="daftarisi-icon">◷</span>
                <span>
                    <h3>Riwayat Pengajuan</h3>
                    <p>Melihat daftar dan status pengajuan izin siswa.</p>
                    <span class="daftarisi-arrow">Lihat riwayat →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=user">
                <span class="daftarisi-icon">♙</span>
                <span>
                    <h3>Data Pengguna</h3>
                    <p>Pengelolaan akun pengguna dalam aplikasi.</p>
                    <span class="daftarisi-arrow">Lihat fitur →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=siswa">
                <span class="daftarisi-icon">♧</span>
                <span>
                    <h3>Data Siswa</h3>
                    <p>Informasi data siswa yang terdaftar di sekolah.</p>
                    <span class="daftarisi-arrow">Lihat fitur →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=kelas">
                <span class="daftarisi-icon">▤</span>
                <span>
                    <h3>Data Kelas</h3>
                    <p>Pengelolaan informasi kelas dan rombongan belajar.</p>
                    <span class="daftarisi-arrow">Lihat fitur →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=laporan">
                <span class="daftarisi-icon">▥</span>
                <span>
                    <h3>Laporan</h3>
                    <p>Informasi laporan pengajuan izin siswa.</p>
                    <span class="daftarisi-arrow">Lihat fitur →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=profilsiswa">
                <span class="daftarisi-icon">♙</span>
                <span>
                    <h3>Profil</h3>
                    <p>Melihat dan mengelola informasi profil akun.</p>
                    <span class="daftarisi-arrow">Lihat profil →</span>
                </span>
            </a>

            <a class="daftarisi-card" href="<?= $baseUrl ?>/index.php?halaman=logout">
                <span class="daftarisi-icon">⇥</span>
                <span>
                    <h3>Keluar</h3>
                    <p>Mengakhiri sesi setelah selesai menggunakan aplikasi.</p>
                    <span class="daftarisi-arrow">Informasi keluar →</span>
                </span>
            </a>

        </div>

        <section class="daftarisi-role-section">

            <div class="daftarisi-heading">
                <h2>Hak Akses Pengguna</h2>
                <p>IzinLink memiliki beberapa jenis pengguna dengan fungsi berbeda.</p>
            </div>

            <div class="daftarisi-role-grid">

                <article class="daftarisi-role">
                    <span class="daftarisi-role-icon">♙</span>
                    <h3>Administrator</h3>
                    <p>
                        Mengelola data pengguna, siswa, kelas,
                        pengajuan izin, dan informasi laporan.
                    </p>
                </article>

                <article class="daftarisi-role">
                    <span class="daftarisi-role-icon">▤</span>
                    <h3>Guru</h3>
                    <p>
                        Melihat pengajuan izin serta melakukan
                        pemeriksaan dan persetujuan izin siswa.
                    </p>
                </article>

                <article class="daftarisi-role">
                    <span class="daftarisi-role-icon">♧</span>
                    <h3>Siswa</h3>
                    <p>
                        Mengajukan izin keluar kelas dan melihat
                        riwayat serta status pengajuan.
                    </p>
                </article>

            </div>
        </section>

        <section class="daftarisi-cta">
            <h2>Mulai Gunakan IzinLink</h2>
            <p>
                Masuk ke akun untuk menggunakan fitur pengajuan
                dan pengelolaan izin keluar kelas.
            </p>
            <a href="<?= $baseUrl ?>/index.php?halaman=loginuser">
                Masuk Sekarang →
            </a>
        </section>

    </section>
</main>

<?php require BASE_PATH . '/views/component/tamu/footer.php'; ?>
