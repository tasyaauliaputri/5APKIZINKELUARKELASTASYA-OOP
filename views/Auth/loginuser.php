<?php

$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$pesan = $pesan ?? $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$daftarPesan = [
    'kosong' => 'Username dan password wajib diisi.',
    'gagal' => 'Username atau password salah.',
    'role' => 'Akun tidak memiliki hak akses ke aplikasi.',
    'belumterdaftar' => 'Data siswa belum terhubung dengan akun.',
    'daftarberhasil' => 'Pendaftaran berhasil! Silakan masuk menggunakan akun kamu.',
];

if (isset($daftarPesan[$pesan])) {
    $pesan = $daftarPesan[$pesan];
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
@import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');

.login-page {
    width: 100%;
    min-height: calc(100vh - 80px);
    padding: 20px 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        radial-gradient(circle at 10% 15%, #ffe4ef 0, transparent 25%),
        radial-gradient(circle at 90% 85%, #ffeaf3 0, transparent 25%),
        #fff8fb;
    font-family: 'Plus Jakarta Sans', sans-serif;
    box-sizing: border-box;
}

.login-page * {
    box-sizing: border-box;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.login-card {
    width: 100%;
    max-width: 430px;
    padding: 25px 30px 21px;
    background: #fff;
    border: 1px solid #f4dce7;
    border-radius: 23px;
    box-shadow: 0 14px 40px rgba(198, 83, 128, .11);
}

/* LOGO */

.login-logo-area {
    display: flex;
    justify-content: center;
    margin-bottom: 11px;
}

.login-logo-icon {
    width: 59px;
    height: 59px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff0f6;
    border: 1px solid #f7d7e5;
    border-radius: 17px;
}

.login-logo-icon svg {
    width: 45px;
    height: 45px;
}

/* JUDUL */

.login-heading {
    text-align: center;
    color: #c65380;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -.7px;
    margin: 0 0 7px;
}

.login-description {
    text-align: center;
    color: #927b88;
    font-size: 12px;
    line-height: 1.7;
    margin: 0 0 15px;
}

/* KETERANGAN SATU PINTU */

.login-access {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 12px;
    margin-bottom: 17px;
    background: #fff3f8;
    border: 1px solid #f5dce7;
    border-radius: 11px;
    color: #bd527e;
    font-size: 12px;
    font-weight: 700;
}

.login-access i {
    font-size: 15px;
}

/* PESAN */

.login-message {
    padding: 10px 12px;
    margin-bottom: 14px;
    border-radius: 9px;
    background: #fff0f0;
    border: 1px solid #f5cccc;
    color: #b42335;
    font-size: 11px;
    line-height: 1.6;
}

/* FORM */

.login-group {
    margin-bottom: 13px;
}

.login-group label {
    display: block;
    color: #604452;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 7px;
}

.login-input-wrap {
    position: relative;
}

.login-input-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #c77b9d;
    font-size: 16px;
}

.login-input {
    display: block;
    width: 100%;
    height: 44px;
    padding: 0 13px 0 42px;
    border: 1px solid #ead6e0;
    border-radius: 10px;
    outline: none;
    background: #fffafd;
    color: #604452;
    font-size: 12px;
    transition: .25s;
}

.login-input::placeholder {
    color: #b7a4ae;
}

.login-input:focus {
    border-color: #d95791;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .10);
}

/* TOMBOL MASUK */

.login-button {
    width: 100%;
    height: 46px;
    margin-top: 3px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #e36a9e, #c94d85);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 6px 15px rgba(201, 77, 133, .18);
    transition: .25s;
}

.login-button:hover {
    background: linear-gradient(135deg, #d95791, #b83e76);
    transform: translateY(-1px);
}

/* PENDAFTARAN */

.login-register {
    margin-top: 16px;
    padding-top: 13px;
    border-top: 1px solid #f3e5eb;
    text-align: center;
    color: #917987;
    font-size: 11px;
    line-height: 1.7;
}

.login-register a {
    color: #c65380;
    font-weight: 800;
    text-decoration: none;
}

.login-register a:hover {
    text-decoration: underline;
}

/* INFORMASI ADMIN DAN GURU */

.login-admin-info {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 9px;
    padding: 9px 10px;
    background: #fff8fb;
    border-radius: 9px;
    color: #987d8c;
    font-size: 10px;
    line-height: 1.6;
    text-align: center;
}

.login-admin-info i {
    color: #d95791;
    font-size: 14px;
    flex-shrink: 0;
}

/* KEMBALI */

.login-back {
    display: block;
    text-align: center;
    margin-top: 13px;
    color: #c65380;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.login-back:hover {
    color: #a9366b;
}

/* RESPONSIVE HP */

@media (max-width: 480px) {
    .login-page {
        min-height: calc(100vh - 70px);
        padding: 16px 12px;
    }

    .login-card {
        padding: 23px 20px 19px;
        border-radius: 19px;
    }

    .login-heading {
        font-size: 22px;
    }

    .login-description {
        font-size: 11px;
    }
}

/* LAYAR PENDEK */

@media (max-height: 700px) {
    .login-page {
        align-items: flex-start;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    .login-card {
        padding-top: 18px;
        padding-bottom: 16px;
    }

    .login-logo-area {
        margin-bottom: 7px;
    }

    .login-logo-icon {
        width: 49px;
        height: 49px;
    }

    .login-logo-icon svg {
        width: 38px;
        height: 38px;
    }

    .login-description {
        margin-bottom: 11px;
    }

    .login-access {
        margin-bottom: 12px;
    }
}
</style>

<div class="login-page">
    <div class="login-card">

        <!-- LOGO -->
        <div class="login-logo-area">
            <div class="login-logo-icon">
                <svg viewBox="0 0 64 64" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M13 17C13 14.8 14.8 13 17 13H39L51 25V51C51 53.2 49.2 55 47 55H17C14.8 55 13 53.2 13 51V17Z"
                          fill="#FFF0F6" stroke="#D95791"
                          stroke-width="3" stroke-linejoin="round"/>
                    <path d="M39 13V25H51"
                          stroke="#D95791" stroke-width="3"
                          stroke-linejoin="round"/>
                    <path d="M21 31H39M21 38H34"
                          stroke="#D95791" stroke-width="3"
                          stroke-linecap="round"/>
                    <circle cx="43" cy="45" r="10" fill="#D95791"/>
                    <path d="M38.5 45L42 48.5L48 41.5"
                          stroke="white" stroke-width="2.8"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 12L29 4L49 12L29 20L9 12Z"
                          fill="#D95791"/>
                    <path d="M17 16V23C24 28 34 28 41 23V16"
                          stroke="#D95791" stroke-width="2.5"
                          stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <!-- JUDUL -->
        <h2 class="login-heading">
            Selamat Datang!
        </h2>

        <p class="login-description">
            Masuk ke akun IzinLink untuk mengakses
            layanan izin keluar kelas.
        </p>

        <!-- SATU PINTU -->
        <div class="login-access">
            <i class="bi bi-shield-lock-fill"></i>
            Satu Pintu untuk Admin, Guru, dan Siswa
        </div>

        <!-- PESAN -->
        <?php if (!empty($pesan)): ?>
            <div class="login-message">
                <i class="bi bi-exclamation-circle"></i>
                <?= $e($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form action="index.php?halaman=loginuser" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
            >

            <div class="login-group">
                <label for="username">Username</label>

                <div class="login-input-wrap">
                    <i class="bi bi-person"></i>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="login-input"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="login-group">
                <label for="password">Password</label>

                <div class="login-input-wrap">
                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="login-button">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk ke IzinLink
            </button>

        </form>

        <!-- DAFTAR SISWA -->
        <div class="login-register">
            Belum punya akun Siswa?
            <a href="index.php?halaman=registerpeserta">
                Daftar sekarang
            </a>
        </div>

        <!-- INFORMASI ADMIN DAN GURU -->
        <div class="login-admin-info">
            <i class="bi bi-info-circle-fill"></i>
            <span>
                Admin dan Guru menggunakan akun yang telah
                diberikan oleh pihak sekolah.
            </span>
        </div>

        <!-- KEMBALI -->
        <a href="index.php?halaman=home" class="login-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda
        </a>

    </div>
</div>