
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$namaSiswa = trim((string) (
    $dataSiswa['nama']
    ?? $dataSiswa['namasiswa']
    ?? $dataSiswa['nama_lengkap']
    ?? $_SESSION['namasiswa']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? 'Siswa'
));

if ($namaSiswa === '') {
    $namaSiswa = 'Siswa';
}

$linkDashboard = $baseUrl . '/index.php?halaman=dashboardsiswa';

?>

<div class="pengajuan-page">

    <div class="pengajuan-heading">
        <div>
            <h1>Ajukan Izin</h1>
            <p>Isi formulir untuk mengajukan izin keluar kelas.</p>
        </div>
    </div>

    <div class="pengajuan-page-title">
        <h2>Tambah Pengajuan Izin</h2>
        <p>Silakan isi formulir untuk mengajukan izin keluar kelas.</p>
    </div>

    <div class="pengajuan-content">

        <section class="pengajuan-card">

            <div class="pengajuan-card-title">
                <h4>Formulir Pengajuan</h4>
                <p>Lengkapi data pengajuan izin dengan benar.</p>
            </div>

            <div class="pengajuan-field">
                <label for="nama_siswa">Nama Siswa</label>

                <input
                    type="text"
                    id="nama_siswa"
                    value="<?= $e($namaSiswa); ?>"
                    readonly
                >

                <small>
                    Nama siswa diambil dari akun yang sedang login.
                </small>
            </div>

            <form
                action="<?= $e($baseUrl); ?>/index.php?halaman=simpanpengajuan"
                method="POST"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
                >

                <div class="pengajuan-field">
                    <label for="tujuan">
                        Tujuan Izin <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="tujuan"
                        id="tujuan"
                        placeholder="Contoh: UKS, kantor guru, perpustakaan..."
                        maxlength="100"
                        required
                    >

                    <small>
                        Tuliskan tujuan izin keluar kelas dengan jelas.
                    </small>
                </div>

                <div class="pengajuan-field">
                    <label for="alasan">
                        Alasan Izin <span>*</span>
                    </label>

                    <textarea
                        name="alasan"
                        id="alasan"
                        placeholder="Tuliskan alasan kamu mengajukan izin..."
                        required
                    ></textarea>
                </div>

                <div class="pengajuan-field">
                    <label for="waktukeluar">
                        Waktu Keluar <span>*</span>
                    </label>

                    <input
                        type="datetime-local"
                        name="waktukeluar"
                        id="waktukeluar"
                        required
                    >
                </div>

                <div class="pengajuan-buttons">

                    <a
                        href="<?= $e($linkDashboard); ?>"
                        class="pengajuan-btn pengajuan-btn-kembali"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="pengajuan-btn pengajuan-btn-kirim"
                    >
                        <i class="bi bi-send-fill"></i>
                        Kirim Pengajuan
                    </button>

                </div>

            </form>

        </section>

        <aside class="pengajuan-side">

            <div class="pengajuan-side-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <h4>Informasi Pengajuan</h4>

            <p>
                Pastikan tujuan, alasan, dan waktu keluar sudah sesuai
                sebelum mengirimkan pengajuan izin.
            </p>

            <div class="pengajuan-side-divider"></div>

            <h4>Alur Pengajuan</h4>

            <div class="pengajuan-step">
                <div class="pengajuan-step-number">1</div>
                <div>
                    <strong>Isi Formulir</strong>
                    <span>Lengkapi data pengajuan izin.</span>
                </div>
            </div>

            <div class="pengajuan-step">
                <div class="pengajuan-step-number">2</div>
                <div>
                    <strong>Menunggu Pemeriksaan</strong>
                    <span>Guru memeriksa pengajuan yang dikirim.</span>
                </div>
            </div>

            <div class="pengajuan-step">
                <div class="pengajuan-step-number">3</div>
                <div>
                    <strong>Hasil Persetujuan</strong>
                    <span>Status pengajuan dapat dilihat di riwayat.</span>
                </div>
            </div>

        </aside>

    </div>

</div>

<style>
.pengajuan-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    min-width: 0;
    box-sizing: border-box;
}

.pengajuan-heading {
    margin-bottom: 24px;
}

.pengajuan-heading h1 {
    margin: 0 0 8px;
    color: #c65380;
    font-size: 27px;
    font-weight: 700;
}

.pengajuan-heading p {
    margin: 0;
    color: #888;
    font-size: 14px;
}

.pengajuan-page-title {
    margin-bottom: 22px;
}

.pengajuan-page-title h2 {
    margin: 0 0 7px;
    color: #49343e;
    font-size: 21px;
    font-weight: 700;
}

.pengajuan-page-title p {
    margin: 0;
    color: #888;
    font-size: 13px;
}

.pengajuan-content {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 260px;
    gap: 22px;
    align-items: start;
}

.pengajuan-card {
    min-width: 0;
    padding: 26px;
    background: #fff;
    border: 1px solid #f1dce6;
    border-radius: 15px;
    box-shadow: 0 4px 16px rgba(169, 47, 104, .05);
    box-sizing: border-box;
}

.pengajuan-card-title {
    margin-bottom: 24px;
    padding-bottom: 17px;
    border-bottom: 1px solid #f3e5eb;
}

.pengajuan-card-title h4 {
    margin: 0 0 5px;
    color: #633b4d;
    font-size: 16px;
    font-weight: 800;
}

.pengajuan-card-title p {
    margin: 0;
    color: #a58b98;
    font-size: 12px;
}

.pengajuan-field {
    margin-bottom: 21px;
}

.pengajuan-field label {
    display: block;
    margin-bottom: 9px;
    color: #70475a;
    font-size: 13px;
    font-weight: 700;
}

.pengajuan-field label span {
    color: #d95791;
}

.pengajuan-field input,
.pengajuan-field textarea {
    display: block;
    width: 100%;
    min-height: 45px;
    padding: 11px 13px;
    border: 1px solid #ead5df;
    border-radius: 9px;
    outline: none;
    background: #fffafd;
    color: #533c48;
    font-family: inherit;
    font-size: 13px;
    box-sizing: border-box;
}

.pengajuan-field textarea {
    min-height: 120px;
    resize: vertical;
}

.pengajuan-field input:focus,
.pengajuan-field textarea:focus {
    border-color: #d95791;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .09);
}

.pengajuan-field input[readonly] {
    background: #fff5f9;
}

.pengajuan-field small {
    display: block;
    margin-top: 7px;
    color: #a58b98;
    font-size: 11px;
}

.pengajuan-buttons {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #f3e5eb;
}

.pengajuan-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 19px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
    box-sizing: border-box;
}

.pengajuan-btn-kembali {
    color: #875b70;
    background: #fff;
    border: 1px solid #ead5df;
}

.pengajuan-btn-kirim {
    color: #fff;
    background: #c65380;
    border: 1px solid #c65380;
}

.pengajuan-btn-kirim:hover {
    background: #a94370;
}

.pengajuan-side {
    min-width: 0;
    padding: 22px;
    background: #fff;
    border: 1px solid #f1dce6;
    border-radius: 15px;
    box-sizing: border-box;
}

.pengajuan-side-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    border-radius: 12px;
    background: #fdeaf2;
    color: #c65380;
    font-size: 20px;
}

.pengajuan-side h4 {
    margin: 0 0 9px;
    color: #633b4d;
    font-size: 14px;
    font-weight: 800;
}

.pengajuan-side p {
    margin: 0;
    color: #987888;
    font-size: 12px;
    line-height: 1.8;
}

.pengajuan-side-divider {
    height: 1px;
    margin: 19px 0;
    background: #f3e5eb;
}

.pengajuan-step {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    margin-bottom: 15px;
}

.pengajuan-step:last-child {
    margin-bottom: 0;
}

.pengajuan-step-number {
    width: 25px;
    height: 25px;
    display: flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fdeaf2;
    color: #bd4c7c;
    font-size: 11px;
    font-weight: 800;
}

.pengajuan-step strong {
    display: block;
    margin-bottom: 3px;
    color: #70475a;
    font-size: 11px;
}

.pengajuan-step span {
    color: #a58b98;
    font-size: 11px;
    line-height: 1.5;
}

@media (max-width: 900px) {
    .pengajuan-content {
        grid-template-columns: 1fr;
    }

    .pengajuan-side {
        display: none;
    }
}

@media (max-width: 600px) {
    .pengajuan-heading h1 {
        font-size: 22px;
    }

    .pengajuan-page-title h2 {
        font-size: 19px;
    }

    .pengajuan-card {
        padding: 19px 15px;
    }

    .pengajuan-buttons {
        flex-direction: column-reverse;
    }

    .pengajuan-btn {
        width: 100%;
    }
}
</style>
