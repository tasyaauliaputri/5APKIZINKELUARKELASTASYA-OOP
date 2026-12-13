
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pesan = $pesan ?? ($_GET['pesan'] ?? '');
$daftarKelas = $daftarKelas ?? [];

$e = static function ($nilai): string {
    return htmlspecialchars(
        (string) ($nilai ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$daftarPesan = [
    'kosong' => 'Semua kolom wajib diisi.',
    'password' => 'Password minimal 6 karakter.',
    'username' => 'Username sudah digunakan. Silakan gunakan username lain.',
    'usernamepanjang' => 'Username maksimal 20 karakter.',
    'nama' => 'Nama lengkap maksimal 50 karakter.',
    'nohppanjang' => 'Nomor HP maksimal 14 karakter.',
    'alamatpanjang' => 'Alamat maksimal 50 karakter.',
    'kelas' => 'Kelas yang dipilih tidak ditemukan.',
    'gagal' => 'Pendaftaran gagal. Silakan periksa kembali data dan coba lagi.',
    'csrf' => 'Formulir sudah kedaluwarsa. Silakan muat ulang halaman.',
];

$pesanTampil = $daftarPesan[$pesan] ?? '';

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : rtrim(
        str_replace(
            '\\',
            '/',
            dirname($_SERVER['SCRIPT_NAME'] ?? '')
        ),
        '/'
    );

if ($baseUrl === '.') {
    $baseUrl = '';
}

$token = $_SESSION['csrf_token'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun Siswa | IzinLink</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            padding: 30px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff8fb;
            font-family: Arial, Helvetica, sans-serif;
            color: #444;
        }

        .register-container {
            width: 100%;
            max-width: 490px;
            padding: 32px;
            background: #ffffff;
            border: 1px solid #f5dce8;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(190, 90, 135, 0.10);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo h1 {
            color: #c65380;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo p {
            margin-top: 7px;
            color: #888;
            font-size: 13px;
        }

        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h2 {
            color: #444;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .judul p {
            color: #888;
            font-size: 13px;
            line-height: 1.6;
        }

        .pesan-error {
            padding: 12px 14px;
            margin-bottom: 18px;
            background: #fff0f2;
            border: 1px solid #f3c4ce;
            border-radius: 10px;
            color: #b42345;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e8d5df;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #444;
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #d95791;
            box-shadow: 0 0 0 3px rgba(217, 87, 145, 0.10);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #aaa;
        }

        .btn-daftar {
            width: 100%;
            padding: 13px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            background: #d95791;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-daftar:hover {
            background: #c4477f;
        }

        .btn-daftar:disabled {
            background: #d9b6c7;
            cursor: not-allowed;
        }

        .tautan {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            line-height: 1.9;
            color: #777;
        }

        .tautan a {
            color: #c65380;
            font-weight: 700;
            text-decoration: none;
        }

        .tautan a:hover {
            text-decoration: underline;
        }

        .catatan {
            margin-top: 17px;
            text-align: center;
            color: #aaa;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            body {
                padding: 18px 12px;
                align-items: flex-start;
            }

            .register-container {
                padding: 25px 20px;
                border-radius: 16px;
            }

            .logo h1 {
                font-size: 27px;
            }

            .judul h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="logo">
        <h1>IzinLink</h1>
        <p>Sistem Informasi Izin Keluar Kelas</p>
    </div>

    <div class="judul">
        <h2>Daftar Akun Siswa</h2>
        <p>
            Silakan lengkapi informasi berikut untuk membuat
            akun siswa IzinLink.
        </p>
    </div>

    <?php if ($pesanTampil !== ''): ?>
        <div class="pesan-error">
            <?= $e($pesanTampil) ?>
        </div>
    <?php endif; ?>

    <form
        action=""
        method="POST"
        autocomplete="on"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= $e($token) ?>"
        >

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>

            <input
                type="text"
                id="nama"
                name="nama"
                maxlength="50"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                required
            >
        </div>

        <div class="form-group">
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                maxlength="20"
                placeholder="Buat username"
                autocomplete="username"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="6"
                placeholder="Minimal 6 karakter"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="nohp">Nomor HP</label>

            <input
                type="tel"
                id="nohp"
                name="nohp"
                maxlength="14"
                placeholder="Masukkan nomor HP"
                autocomplete="tel"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>

            <textarea
                id="alamat"
                name="alamat"
                maxlength="50"
                placeholder="Masukkan alamat tempat tinggal"
                autocomplete="street-address"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label for="idkelas">Kelas</label>

            <select
                id="idkelas"
                name="idkelas"
                required
            >
                <option value="">-- Pilih Kelas --</option>

                <?php foreach ($daftarKelas as $kelas): ?>
                    <option value="<?= (int) $kelas['idkelas'] ?>">
                        <?= $e($kelas['namakelas']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <button
            type="submit"
            class="btn-daftar"
            <?= empty($daftarKelas) ? 'disabled' : '' ?>
        >
            Daftar Sekarang
        </button>

    </form>

    <div class="tautan">
        Sudah memiliki akun?
        <a href="<?= $e($baseUrl) ?>/index.php?halaman=loginsiswa">
            Masuk di sini
        </a>

        <br>

        <a href="<?= $e($baseUrl) ?>/index.php?halaman=home">
            Kembali ke Beranda
        </a>
    </div>

    <div class="catatan">
        © <?= date('Y') ?> IzinLink
    </div>

</div>

</body>
</html>
