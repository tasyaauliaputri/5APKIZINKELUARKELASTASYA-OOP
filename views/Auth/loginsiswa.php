
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pesan = trim((string) ($_GET['pesan'] ?? ''));

// Ambil token CSRF dari session yang dibuat oleh index.php.
$csrfToken = (string) ($_SESSION['csrf_token'] ?? '');

$daftarPesan = [
    'daftarberhasil' => [
        'judul' => 'Pendaftaran Berhasil!',
        'isi' => 'Akun siswa kamu berhasil dibuat. Silakan masuk menggunakan username dan password yang sudah didaftarkan.',
        'jenis' => 'berhasil'
    ],
    'kosong' => [
        'judul' => 'Data Belum Lengkap',
        'isi' => 'Silakan isi username dan password terlebih dahulu.',
        'jenis' => 'peringatan'
    ],
    'gagal' => [
        'judul' => 'Login Gagal',
        'isi' => 'Username atau password tidak sesuai. Silakan periksa kembali.',
        'jenis' => 'error'
    ],
    'belumterdaftar' => [
        'judul' => 'Data Siswa Belum Ditemukan',
        'isi' => 'Akun siswa belum terhubung dengan data siswa. Silakan hubungi administrator.',
        'jenis' => 'peringatan'
    ],
    'role' => [
        'judul' => 'Akses Tidak Sesuai',
        'isi' => 'Silakan gunakan akun siswa untuk masuk melalui halaman ini.',
        'jenis' => 'peringatan'
    ]
];

$notifikasi = $daftarPesan[$pesan] ?? null;

$scriptDir = str_replace(
    '\\',
    '/',
    dirname($_SERVER['SCRIPT_NAME'] ?? '')
);

$baseUrl = ($scriptDir === '/' || $scriptDir === '.')
    ? ''
    : rtrim($scriptDir, '/');

$alamatLogin = $baseUrl . '/index.php?halaman=loginsiswa';
$alamatDaftar = $baseUrl . '/index.php?halaman=registerpeserta';
$alamatBeranda = $baseUrl . '/index.php?halaman=home';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk Siswa | IzinLink</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink: #d95791;
            --pink-dark: #bd427a;
            --pink-soft: #fff0f6;
            --pink-light: #fff8fb;
            --text: #39313a;
            --muted: #91838d;
            --border: #f1dce6;
            --white: #ffffff;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
            background:
                radial-gradient(circle at 10% 10%, #ffe1ee 0, transparent 30%),
                radial-gradient(circle at 90% 90%, #fce5f0 0, transparent 30%),
                var(--pink-light);
            color: var(--text);
            display: flex;
            flex-direction: column;
        }

        .navbar {
            width: 100%;
            min-height: 76px;
            padding: 15px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, .92);
            border-bottom: 1px solid #f7e5ed;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--pink-dark);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, #e879a9, #c74782);
            font-size: 22px;
            font-weight: 900;
            box-shadow: 0 5px 13px rgba(201, 71, 130, .2);
        }

        .brand-name {
            font-size: 23px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .navbar-link {
            color: var(--pink-dark);
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
        }

        .navbar-link:hover {
            color: #91315d;
        }

        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            background: var(--white);
            border: 1px solid #f5e3eb;
            border-radius: 25px;
            box-shadow: 0 15px 45px rgba(157, 78, 112, .10);
        }

        .icon-wrapper {
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            display: grid;
            place-items: center;
            border-radius: 24px;
            background: var(--pink-soft);
            color: var(--pink);
            font-size: 35px;
        }

        .heading {
            text-align: center;
            margin-bottom: 27px;
        }

        .heading h1 {
            color: #39313a;
            font-size: 27px;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 15px;
            border-radius: 13px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert strong {
            display: block;
            margin-bottom: 3px;
            font-size: 14px;
        }

        .alert.berhasil {
            color: #286b4b;
            background: #effaf3;
            border: 1px solid #ccebd7;
        }

        .alert.error {
            color: #a43c52;
            background: #fff1f3;
            border: 1px solid #f5d0d8;
        }

        .alert.peringatan {
            color: #91621e;
            background: #fff8e9;
            border: 1px solid #f3e2b9;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 800;
            color: #51434d;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;
            background: #fffafd;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            transition: .2s;
        }

        .input-wrapper input:focus {
            border-color: var(--pink);
            background: white;
            box-shadow: 0 0 0 3px rgba(217, 87, 145, .11);
        }

        .input-wrapper input::placeholder {
            color: #b6a8b0;
        }

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--pink-dark);
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .password-input {
            padding-right: 75px !important;
        }

        .button-login {
            width: 100%;
            height: 50px;
            margin-top: 7px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #e879a9, #c74782);
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 7px 17px rgba(199, 71, 130, .2);
            transition: .2s;
        }

        .button-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(199, 71, 130, .25);
        }

        .register-text {
            margin-top: 25px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .register-link {
            display: inline-block;
            margin-top: 5px;
            color: var(--pink-dark);
            text-decoration: none;
            font-weight: 900;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            background: #f3e7ed;
            margin: 23px 0 17px;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #897782;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .back-link:hover {
            color: var(--pink-dark);
        }

        .footer {
            padding: 18px;
            text-align: center;
            color: #a3949d;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 13px 20px;
            }

            .brand-name {
                font-size: 21px;
            }

            .main {
                padding: 28px 15px;
            }

            .login-card {
                padding: 29px 22px;
                border-radius: 21px;
            }

            .heading h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="<?= $e($alamatBeranda) ?>" class="brand">
            <div class="brand-icon">I</div>
            <span class="brand-name">IzinLink</span>
        </a>

        <a href="<?= $e($alamatBeranda) ?>" class="navbar-link">
            Beranda
        </a>
    </nav>

    <main class="main">

        <section class="login-card">

            <div class="icon-wrapper">♡</div>

            <div class="heading">
                <h1>Masuk Siswa</h1>
                <p>
                    Selamat datang di IzinLink!
                    Masuk ke akun untuk mengajukan izin keluar kelas.
                </p>
            </div>

            <?php if ($notifikasi): ?>
                <div
                    class="alert <?= $e($notifikasi['jenis']) ?>"
                    role="status"
                >
                    <strong><?= $e($notifikasi['judul']) ?></strong>
                    <?= $e($notifikasi['isi']) ?>
                </div>
            <?php endif; ?>

            <form
                action="<?= $e($alamatLogin) ?>"
                method="POST"
                autocomplete="on"
            >

                <!-- TOKEN CSRF WAJIB UNTUK VALIDASI index.php -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $e($csrfToken) ?>"
                >

                <div class="form-group">
                    <label for="username">Username</label>

                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            maxlength="20"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="button-login">
                    Masuk sebagai Siswa
                </button>

            </form>

            <div class="register-text">
                Belum mempunyai akun?
                <br>

                <a
                    href="<?= $e($alamatDaftar) ?>"
                    class="register-link"
                >
                    Daftar Akun Siswa
                </a>
            </div>

            <div class="divider"></div>

            <a href="<?= $e($alamatBeranda) ?>" class="back-link">
                ← Kembali ke Beranda
            </a>

        </section>

    </main>

    <footer class="footer">
        © <?= date('Y') ?> IzinLink · Sistem Informasi Izin Keluar Kelas
    </footer>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const sedangTersembunyi =
                passwordInput.type === 'password';

            passwordInput.type = sedangTersembunyi
                ? 'text'
                : 'password';

            togglePassword.textContent = sedangTersembunyi
                ? 'Sembunyikan'
                : 'Lihat';
        });
    </script>

</body>
</html>
