
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?>

<?php require BASE_PATH . '/views/component/tamu/navbar.php'; ?>

<!-- Bootstrap Icons untuk halaman Kontak -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
.izin-kontak,
.izin-kontak * {
    box-sizing: border-box;
}

.izin-kontak {
    font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
    color: #39313a;
    background: #ffffff;
    overflow: hidden;
}

.izin-kontak a {
    text-decoration: none;
}

.izin-kontak .ik-container {
    width: min(1140px, calc(100% - 40px));
    margin: auto;
}

/* HERO */
.ik-hero {
    position: relative;
    padding: 95px 0 100px;
    background:
        radial-gradient(circle at 90% 20%, rgba(255,190,218,.32), transparent 25%),
        radial-gradient(circle at 10% 90%, rgba(255,220,235,.65), transparent 28%),
        linear-gradient(135deg, #fff5f9, #fffafd 55%, #fff0f6);
}

.ik-hero::before,
.ik-hero::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(217,87,145,.13);
    border-radius: 50%;
}

.ik-hero::before {
    width: 260px;
    height: 260px;
    top: -120px;
    right: 12%;
}

.ik-hero::after {
    width: 170px;
    height: 170px;
    bottom: -85px;
    left: 8%;
}

.ik-hero-content {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1.15fr .85fr;
    align-items: center;
    gap: 65px;
}

.ik-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 18px;
    border-radius: 50px;
    background: #ffe4ef;
    color: #c65380;
    font-size: 13px;
    font-weight: 750;
    letter-spacing: .3px;
}

.ik-label i {
    font-size: 15px;
}

.ik-label-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d95791;
}

.ik-hero h1 {
    margin: 25px 0 20px;
    font-family: Georgia, serif;
    font-size: clamp(42px, 5.5vw, 66px);
    font-weight: 700;
    line-height: 1.12;
    letter-spacing: -2px;
    color: #39313a;
}

.ik-hero h1 span,
.ik-contact-intro h2 span,
.ik-bottom h2 span {
    color: #d95791;
}

.ik-hero-description {
    max-width: 530px;
    color: #817580;
    font-size: 16px;
    line-height: 1.9;
    margin: 0;
}

.ik-hero-note {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
    color: #8d7583;
    font-size: 13px;
    font-weight: 600;
}

.ik-hero-note-icon {
    width: 39px;
    height: 39px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: #d95791;
    background: white;
    box-shadow: 0 5px 15px rgba(180,90,130,.08);
    font-size: 19px;
}

/* ILUSTRASI */
.ik-hero-visual {
    position: relative;
    min-height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ik-visual-main {
    width: 275px;
    height: 275px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 48% 52% 58% 42% / 45% 44% 56% 55%;
    background: linear-gradient(145deg, #ffdce9, #fff0f6);
    box-shadow: 0 20px 55px rgba(199,89,139,.13);
}

.ik-visual-icon {
    width: 115px;
    height: 115px;
    display: grid;
    place-items: center;
    border-radius: 32px;
    background: white;
    color: #d95791;
    font-size: 55px;
    box-shadow: 0 12px 35px rgba(200,80,135,.12);
}

.ik-visual-main strong {
    margin-top: 20px;
    color: #bd507e;
    font-family: Georgia, serif;
    font-size: 24px;
}

.ik-visual-main small {
    margin-top: 7px;
    color: #a77f94;
    font-size: 11px;
    letter-spacing: 1px;
}

.ik-floating {
    position: absolute;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 17px;
    border: 1px solid #f8e2ec;
    border-radius: 16px;
    background: white;
    box-shadow: 0 12px 30px rgba(130,75,105,.10);
    color: #62535d;
    font-size: 12px;
    font-weight: 700;
}

.ik-floating span {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    background: #fff0f6;
    color: #d95791;
    font-size: 17px;
}

.ik-floating.one {
    top: 35px;
    right: -5px;
}

.ik-floating.two {
    bottom: 30px;
    left: -15px;
}

/* SECTION */
.ik-section {
    padding: 85px 0;
}

.ik-section-heading {
    text-align: center;
    margin-bottom: 48px;
}

.ik-section-heading small {
    color: #d95791;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.ik-section-heading h2 {
    margin: 13px 0;
    color: #39313a;
    font-family: Georgia, serif;
    font-size: clamp(29px, 4vw, 39px);
    font-weight: 700;
}

.ik-section-heading p {
    color: #8a8089;
    font-size: 14px;
    line-height: 1.8;
}

.ik-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 23px;
}

.ik-info-card {
    position: relative;
    padding: 30px 27px;
    min-height: 225px;
    border: 1px solid #f5e1ea;
    border-radius: 22px;
    background: white;
    box-shadow: 0 9px 30px rgba(130,75,105,.045);
    transition: .3s ease;
}

.ik-info-card:hover {
    transform: translateY(-7px);
    border-color: #edbfd2;
    box-shadow: 0 18px 35px rgba(190,85,135,.10);
}

.ik-info-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border-radius: 17px;
    background: #fff0f6;
    color: #d95791;
    font-size: 26px;
    margin-bottom: 24px;
}

.ik-info-card h3 {
    margin-bottom: 12px;
    font-size: 17px;
    font-weight: 750;
    color: #443943;
}

.ik-info-card p {
    margin: 0;
    color: #8b8089;
    font-size: 13px;
    line-height: 1.9;
}

/* FORMULIR */
.ik-contact-area {
    padding: 85px 0;
    background: #fff7fa;
}

.ik-contact-layout {
    display: grid;
    grid-template-columns: .8fr 1.2fr;
    align-items: start;
    gap: 35px;
}

.ik-contact-intro {
    padding: 20px 5px;
}

.ik-contact-intro h2 {
    margin: 20px 0;
    font-family: Georgia, serif;
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.3;
    color: #39313a;
}

.ik-contact-intro > p {
    color: #827782;
    font-size: 14px;
    line-height: 1.9;
}

.ik-contact-benefit {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-top: 24px;
    color: #655762;
    font-size: 13px;
    font-weight: 600;
}

.ik-benefit-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: white;
    color: #d95791;
    font-size: 17px;
}

.ik-form-card {
    padding: 38px;
    background: white;
    border: 1px solid #f3dfe8;
    border-radius: 25px;
    box-shadow: 0 15px 45px rgba(150,70,110,.07);
}

.ik-form-heading {
    margin-bottom: 28px;
}

.ik-form-heading h3 {
    margin: 12px 0 8px;
    color: #39313a;
    font-family: Georgia, serif;
    font-size: 26px;
}

.ik-form-heading p {
    color: #91858f;
    font-size: 13px;
    line-height: 1.7;
}

.ik-form-group {
    margin-bottom: 21px;
}

.ik-form-group label {
    display: block;
    margin-bottom: 9px;
    color: #51434c;
    font-size: 13px;
    font-weight: 750;
}

.ik-form-group input,
.ik-form-group textarea {
    display: block;
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #efdee6;
    border-radius: 12px;
    outline: none;
    background: #fffdfd;
    color: #39313a;
    font-family: inherit;
    font-size: 13px;
    transition: .25s;
}

.ik-form-group input::placeholder,
.ik-form-group textarea::placeholder {
    color: #b7aab3;
}

.ik-form-group input:focus,
.ik-form-group textarea:focus {
    border-color: #d95791;
    background: white;
    box-shadow: 0 0 0 4px rgba(217,87,145,.09);
}

.ik-form-group textarea {
    min-height: 135px;
    resize: vertical;
}

.ik-submit {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 15px 20px;
    border: none;
    border-radius: 13px;
    background: linear-gradient(135deg,#e978a9,#cc5087);
    box-shadow: 0 8px 20px rgba(217,87,145,.20);
    color: white;
    font-size: 14px;
    font-weight: 750;
    cursor: pointer;
    transition: .25s;
}

.ik-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(217,87,145,.28);
}

.ik-form-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 16px;
    margin-top: 22px;
    border: 1px solid #f5e1ea;
    border-radius: 13px;
    background: #fff8fb;
    color: #8b7885;
    font-size: 12px;
    line-height: 1.8;
}

.ik-form-note span {
    color: #d95791;
    font-size: 18px;
}

/* PENUTUP */
.ik-bottom {
    padding: 55px 20px;
    text-align: center;
    background: white;
}

.ik-bottom h2 {
    color: #39313a;
    font-family: Georgia, serif;
    font-size: 28px;
}

.ik-bottom p {
    max-width: 550px;
    margin: 13px auto 0;
    color: #91858f;
    font-size: 13px;
    line-height: 1.8;
}

/* RESPONSIVE */
@media (max-width: 850px) {
    .ik-hero-content {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 35px;
    }

    .ik-hero-description {
        margin: auto;
    }

    .ik-hero-note {
        justify-content: center;
    }

    .ik-hero-visual {
        min-height: 300px;
    }

    .ik-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ik-contact-layout {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .ik-contact-intro {
        text-align: center;
    }

    .ik-contact-benefit {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .ik-container {
        width: calc(100% - 30px) !important;
    }

    .ik-hero {
        padding: 65px 0;
    }

    .ik-hero h1 {
        letter-spacing: -1px;
    }

    .ik-hero-description {
        font-size: 14px;
    }

    .ik-hero-visual {
        min-height: 270px;
    }

    .ik-visual-main {
        width: 220px;
        height: 220px;
    }

    .ik-visual-icon {
        width: 85px;
        height: 85px;
        font-size: 42px;
    }

    .ik-visual-main strong {
        font-size: 20px;
    }

    .ik-floating {
        padding: 9px 11px;
        font-size: 10px;
    }

    .ik-floating.one {
        right: -2px;
    }

    .ik-floating.two {
        left: -2px;
    }

    .ik-section,
    .ik-contact-area {
        padding: 60px 0;
    }

    .ik-info-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .ik-info-card {
        min-height: auto;
        padding: 25px;
    }

    .ik-form-card {
        padding: 23px 19px;
        border-radius: 19px;
    }

    .ik-form-heading h3 {
        font-size: 23px;
    }
}
</style>

<div class="izin-kontak">

    <!-- HERO -->
    <section class="ik-hero">
        <div class="ik-container">
            <div class="ik-hero-content">

                <div class="ik-hero-text">
                    <span class="ik-label">
                        <span class="ik-label-dot"></span>
                        PUSAT INFORMASI IZINLINK
                    </span>

                    <h1>
                        Kami Siap<br>
                        <span>Membantu Anda.</span>
                    </h1>

                    <p class="ik-hero-description">
                        Punya pertanyaan mengenai IzinLink?
                        Kami menyediakan halaman informasi untuk
                        membantu Anda mengenal layanan sistem
                        informasi izin keluar kelas di sekolah.
                    </p>

                    <div class="ik-hero-note">
                        <span class="ik-hero-note-icon">
                            <i class="bi bi-heart-fill"></i>
                        </span>
                        <span>Informasi dan komunikasi seputar IzinLink</span>
                    </div>
                </div>

                <div class="ik-hero-visual">
                    <div class="ik-visual-main">
                        <div class="ik-visual-icon">
                            <i class="bi bi-envelope-heart"></i>
                        </div>
                        <strong>IzinLink</strong>
                        <small>HUBUNGI KAMI</small>
                    </div>

                    <div class="ik-floating one">
                        <span><i class="bi bi-building"></i></span>
                        Informasi Sekolah
                    </div>

                    <div class="ik-floating two">
                        <span><i class="bi bi-envelope"></i></span>
                        Pesan dan Pertanyaan
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- INFORMASI SEKOLAH -->
    <section class="ik-section">
        <div class="ik-container">

            <div class="ik-section-heading">
                <small>INFORMASI IZINLINK</small>
                <h2>Mengenal Lingkungan Kami</h2>
                <p>
                    Informasi mengenai sekolah dan aplikasi
                    yang digunakan dalam pengelolaan izin keluar kelas.
                </p>
            </div>

            <div class="ik-info-grid">

                <div class="ik-info-card">
                    <div class="ik-info-icon">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <h3>Nama Sekolah</h3>
                    <p>
                        SMKN 1 Karang Baru sebagai lingkungan
                        pendidikan tempat aplikasi IzinLink digunakan.
                    </p>
                </div>

                <div class="ik-info-card">
                    <div class="ik-info-icon">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h3>Aplikasi IzinLink</h3>
                    <p>
                        Sistem Informasi Izin Keluar Kelas untuk
                        membantu proses pengajuan dan pengelolaan
                        izin siswa.
                    </p>
                </div>

                <div class="ik-info-card">
                    <div class="ik-info-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>Pihak Pengelola</h3>
                    <p>
                        Administrator, guru, dan pihak sekolah
                        yang bertugas mengelola penggunaan aplikasi.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FORMULIR KONTAK -->
    <section class="ik-contact-area">
        <div class="ik-container">

            <div class="ik-contact-layout">

                <div class="ik-contact-intro">
                    <span class="ik-label">
                        <i class="bi bi-chat-dots-fill"></i>
                        PESAN DAN PERTANYAAN
                    </span>

                    <h2>
                        Ada yang ingin<br>
                        <span>Anda tanyakan?</span>
                    </h2>

                    <p>
                        Silakan tuliskan pertanyaan atau pesan
                        melalui formulir yang tersedia.
                        Anda dapat membuat draf email untuk
                        disampaikan kepada pihak sekolah.
                    </p>

                    <div class="ik-contact-benefit">
                        <span class="ik-benefit-icon">
                            <i class="bi bi-check-lg"></i>
                        </span>
                        Formulir mudah digunakan
                    </div>

                    <div class="ik-contact-benefit">
                        <span class="ik-benefit-icon">
                            <i class="bi bi-check-lg"></i>
                        </span>
                        Pesan dapat diperiksa sebelum dikirim
                    </div>

                    <div class="ik-contact-benefit">
                        <span class="ik-benefit-icon">
                            <i class="bi bi-check-lg"></i>
                        </span>
                        Tampilan nyaman di HP dan laptop
                    </div>
                </div>

                <div class="ik-form-card">

                    <div class="ik-form-heading">
                        <span class="ik-label">
                            <i class="bi bi-envelope-paper-fill"></i>
                            FORMULIR PESAN
                        </span>

                        <h3>Kirimkan Pertanyaan Anda</h3>
                        <p>
                            Lengkapi informasi berikut untuk membuat
                            draf pesan.
                        </p>
                    </div>

                    <form id="formKontak">

                        <div class="ik-form-group">
                            <label for="namaKontak">Nama Lengkap</label>
                            <input
                                type="text"
                                id="namaKontak"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="ik-form-group">
                            <label for="emailKontak">Alamat Email</label>
                            <input
                                type="email"
                                id="emailKontak"
                                placeholder="contoh@email.com"
                                maxlength="150"
                                required
                            >
                        </div>

                        <div class="ik-form-group">
                            <label for="subjekKontak">Subjek Pesan</label>
                            <input
                                type="text"
                                id="subjekKontak"
                                placeholder="Tuliskan subjek pesan"
                                maxlength="150"
                                required
                            >
                        </div>

                        <div class="ik-form-group">
                            <label for="isiKontak">Isi Pesan</label>
                            <textarea
                                id="isiKontak"
                                placeholder="Tuliskan pertanyaan atau pesan Anda..."
                                maxlength="3000"
                                required
                            ></textarea>
                        </div>

                        <button type="submit" class="ik-submit">
                            <i class="bi bi-envelope"></i>
                            Buat Draf Pesan
                            <i class="bi bi-arrow-right"></i>
                        </button>

                    </form>

                    <div class="ik-form-note">
                        <span><i class="bi bi-info-circle-fill"></i></span>
                        <div>
                            Formulir ini akan membuka aplikasi email
                            untuk membuat draf pesan. Pesan belum
                            otomatis dikirim. Alamat email tujuan
                            pihak sekolah belum ditentukan.
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- PENUTUP -->
    <section class="ik-bottom">
        <h2>
            Terima Kasih Telah Mengenal
            <span>IzinLink</span>
        </h2>

        <p>
            Mendukung pengelolaan izin keluar kelas yang lebih
            teratur, informatif, dan mudah digunakan di lingkungan sekolah.
        </p>
    </section>

</div>

<script>
(function () {
    const form = document.getElementById('formKontak');

    if (!form) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const nama = document.getElementById('namaKontak').value.trim();
        const email = document.getElementById('emailKontak').value.trim();
        const subjek = document.getElementById('subjekKontak').value.trim();
        const pesan = document.getElementById('isiKontak').value.trim();

        if (!nama || !email || !subjek || !pesan) {
            alert('Mohon lengkapi seluruh formulir.');
            return;
        }

        const isiPesan =
            'Nama: ' + nama + '\n' +
            'Email: ' + email + '\n\n' +
            'Pesan:\n' + pesan;

        const mailto =
            'mailto:?subject=' + encodeURIComponent(subjek) +
            '&body=' + encodeURIComponent(isiPesan);

        window.location.href = mailto;
    });
})();
</script>

<?php require BASE_PATH . '/views/component/tamu/footer.php'; ?>
