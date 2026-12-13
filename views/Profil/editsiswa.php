
<?php

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$e = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$dataProfil = $dataProfil ?? [];
$pesan = $pesan ?? '';

$nama = $dataProfil['nama'] ?? $dataProfil['namasiswa'] ?? '';
$username = $dataProfil['username'] ?? '';
$nohp = $dataProfil['nohp'] ?? '';
$alamat = $dataProfil['alamat'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Siswa - IzinLink</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff8fb;
            color: #493642;
            padding: 30px 16px;
        }

        .container {
            max-width: 750px;
            margin: 25px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(190, 91, 139, .10);
        }

        h2 {
            color: #c4477f;
            margin-bottom: 8px;
        }

        .deskripsi {
            color: #927c89;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #f0d5e2;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #c4477f;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .pesan {
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            background: #fff0f5;
            color: #a92f68;
        }

        .tombol {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        button, .kembali {
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #c4477f;
            color: white;
        }

        .kembali {
            background: #f8e8ef;
            color: #a92f68;
        }

        .catatan {
            color: #927c89;
            font-size: 11px;
            margin-top: 6px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 22px 17px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Profil Saya</h2>
    <p class="deskripsi">Perbarui informasi akun dan data profil kamu.</p>

    <?php if ($pesan !== ''): ?>
        <div class="pesan">
            <?php
            $daftarPesan = [
                'kosong' => 'Nama dan username wajib diisi.',
                'password' => 'Kata sandi minimal 6 karakter.',
                'username' => 'Username sudah digunakan.',
                'gagal' => 'Profil gagal diperbarui.'
            ];

            echo $e($daftarPesan[$pesan] ?? $pesan);
            ?>
        </div>
    <?php endif; ?>

    <form action="<?= $e($baseUrl) ?>/index.php?halaman=updateprofilsiswa" method="POST">

        <input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= $e($nama) ?>" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= $e($username) ?>" required>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="text" name="nohp" value="<?= $e($nohp) ?>">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat"><?= $e($alamat) ?></textarea>
        </div>

        <div class="form-group">
            <label>Kata Sandi Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti">
            <p class="catatan">Isi hanya jika ingin mengganti kata sandi.</p>
        </div>

        <div class="tombol">
            <button type="submit">Simpan Perubahan</button>
            <a class="kembali" href="<?= $e($baseUrl) ?>/index.php?halaman=profilsiswa">Kembali</a>
        </div>

    </form>

</div>

</body>
</html>
