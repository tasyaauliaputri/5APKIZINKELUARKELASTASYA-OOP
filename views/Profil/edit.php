
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| VALIDASI ROLE
|--------------------------------------------------------------------------
*/

$roleAktif = strtolower(trim((string) (
    $_SESSION['role']
    ?? $_SESSION['level']
    ?? $_SESSION['hak_akses']
    ?? ''
)));

$daftarAliasRole = [
    'administrator' => 'admin',
    'guru piket' => 'guru',
    'murid' => 'siswa'
];

$roleAktif = $daftarAliasRole[$roleAktif] ?? $roleAktif;

if (
    empty($_SESSION['login']) ||
    !in_array($roleAktif, ['admin', 'guru', 'siswa'], true)
) {
    http_response_code(403);
    exit('Akses halaman edit profil tidak diizinkan.');
}

/*
|--------------------------------------------------------------------------
| FUNGSI DAN DATA PROFIL
|--------------------------------------------------------------------------
*/

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$dataProfil = isset($dataUser) && is_array($dataUser)
    ? $dataUser
    : (
        isset($dataProfil) && is_array($dataProfil)
            ? $dataProfil
            : []
    );

$nama = $dataProfil['nama']
    ?? $dataProfil['nama_lengkap']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? '';

$username = $dataProfil['username']
    ?? $_SESSION['username']
    ?? '';

$nohp = $dataProfil['nohp']
    ?? $dataProfil['nomor_hp']
    ?? '';

$alamat = $dataProfil['alamat'] ?? '';

$foto = $dataProfil['foto']
    ?? $_SESSION['foto']
    ?? 'assets/images/user/default.png';

$fotoUrl = $foto;

if (
    $foto !== '' &&
    !preg_match('/^(https?:\/\/|data:)/i', $foto) &&
    strpos($foto, '/') !== 0
) {
    $fotoUrl = $baseUrl . '/' . ltrim($foto, '/');
}

/*
|--------------------------------------------------------------------------
| PENGATURAN ROLE
|--------------------------------------------------------------------------
*/

$halamanProfil = match ($roleAktif) {
    'admin' => 'profiladmin',
    'guru' => 'profilguru',
    default => 'profilsiswa'
};

$linkUpdateProfil = match ($roleAktif) {
    'admin' => 'updateprofiladmin',
    'guru' => 'updateprofilguru',
    default => 'updateprofilsiswa'
};

$judulRole = match ($roleAktif) {
    'admin' => 'Admin',
    'guru' => 'Guru',
    default => 'Siswa'
};

$pesan = $_GET['pesan'] ?? ($pesan ?? '');

$daftarPesan = [
    'kosong' => 'Nama dan username wajib diisi.',
    'password' => 'Password baru minimal 6 karakter.',
    'username' => 'Username sudah digunakan oleh pengguna lain.',
    'uploadgagal' => 'Foto profil gagal diunggah.',
    'ukurangambar' => 'Ukuran foto maksimal 2 MB.',
    'formatgambar' => 'Format foto harus JPG, PNG, atau WEBP.',
    'gagal' => 'Profil gagal diperbarui. Silakan coba kembali.',
];

$pesanTampil = $daftarPesan[$pesan] ?? '';

$csrfToken = $_SESSION['csrf_token'] ?? '';

if ($csrfToken === '' && function_exists('csrfToken')) {
    $csrfToken = csrfToken();
}

?>

<div class="edit-profil-page">

    <!-- JUDUL HALAMAN -->

    <div class="edit-profil-heading">
        <div>
            <h1>Edit Profil <?= $e($judulRole) ?></h1>
            <p>
                Perbarui informasi akun <?= $e(strtolower($judulRole)) ?>
                IzinLink.
            </p>
        </div>
    </div>

    <!-- PESAN -->

    <?php if ($pesanTampil !== ''): ?>
        <div class="edit-profil-alert" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= $e($pesanTampil) ?>
        </div>
    <?php endif; ?>

    <!-- FORM EDIT PROFIL -->

    <form
        action="index.php?halaman=<?= $e($linkUpdateProfil) ?>"
        method="POST"
        enctype="multipart/form-data"
        class="edit-profil-card"
    >

        <?php if ($csrfToken !== ''): ?>
            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >
        <?php endif; ?>

        <!-- FOTO PROFIL -->

        <div class="edit-profil-header">

            <img
                src="<?= $e($fotoUrl) ?>"
                alt="Foto Profil"
                id="previewFoto"
                onerror="this.onerror=null;this.src='<?= $e($baseUrl) ?>/assets/images/user/default.png';"
            >

            <div class="edit-profil-foto-info">

                <h3>Foto Profil</h3>

                <p>
                    Gunakan foto JPG, PNG, atau WEBP
                    dengan ukuran maksimal 2 MB.
                </p>

                <label for="foto" class="edit-profil-upload">
                    <i class="bi bi-camera-fill"></i>
                    Pilih Foto
                </label>

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    hidden
                >

            </div>

        </div>

        <div class="edit-profil-divider"></div>

        <!-- INPUT DATA -->

        <div class="edit-profil-grid">

            <div class="edit-profil-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    name="nama"
                    id="nama"
                    value="<?= $e($nama) ?>"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="edit-profil-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    value="<?= $e($username) ?>"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="edit-profil-group">
                <label for="nohp">Nomor HP</label>

                <input
                    type="text"
                    name="nohp"
                    id="nohp"
                    value="<?= $e($nohp) ?>"
                    placeholder="Masukkan nomor HP"
                >
            </div>

            <div class="edit-profil-group">
                <label for="password">Password Baru</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    minlength="6"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                >

                <small>
                    Minimal 6 karakter jika ingin mengganti password.
                </small>
            </div>

            <div class="edit-profil-group edit-profil-full">
                <label for="alamat">Alamat</label>

                <textarea
                    name="alamat"
                    id="alamat"
                    rows="4"
                    placeholder="Masukkan alamat"
                ><?= $e($alamat) ?></textarea>
            </div>

        </div>

        <!-- TOMBOL -->

        <div class="edit-profil-actions">

            <a
                href="index.php?halaman=<?= $e($halamanProfil) ?>"
                class="edit-profil-cancel"
            >
                <i class="bi bi-arrow-left"></i>
                Batal
            </a>

            <button type="submit" class="edit-profil-save">
                <i class="bi bi-check-circle-fill"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

<style>

/* =========================================
   HALAMAN EDIT PROFIL
========================================= */

.edit-profil-page {
    width: 100%;
    max-width: 1100px;
    min-width: 0;
    margin: 0 auto;
    color: #49343e;
    font-family: 'Poppins', sans-serif;
}

/* JUDUL */

.edit-profil-heading {
    margin-bottom: 22px;
}

.edit-profil-heading h1 {
    margin: 0 0 7px;
    color: #49343e;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.4;
}

.edit-profil-heading p {
    margin: 0;
    color: #927d87;
    font-size: 13px;
    line-height: 1.7;
}

/* KARTU */

.edit-profil-card {
    width: 100%;
    min-width: 0;
    padding: 28px;
    background: #ffffff;
    border: 1px solid #f2e3e9;
    border-radius: 17px;
    box-shadow: 0 5px 20px rgba(100, 50, 70, 0.045);
}

/* FOTO */

.edit-profil-header {
    display: flex;
    align-items: center;
    gap: 22px;
}

.edit-profil-header img {
    flex: 0 0 auto;
    width: 100px;
    height: 100px;
    object-fit: cover;
    border: 4px solid #f8e3ec;
    border-radius: 50%;
    background: #fff8fb;
}

.edit-profil-foto-info {
    min-width: 0;
}

.edit-profil-foto-info h3 {
    margin: 0 0 7px;
    color: #49343e;
    font-size: 16px;
    font-weight: 700;
}

.edit-profil-foto-info p {
    margin: 0 0 12px;
    color: #927d87;
    font-size: 12px;
    line-height: 1.7;
}

.edit-profil-upload {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    color: #c4477f;
    background: #fff0f6;
    border: 1px solid #f5d9e5;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.edit-profil-upload:hover {
    background: #fce2ed;
}

/* PEMBATAS */

.edit-profil-divider {
    width: 100%;
    height: 1px;
    margin: 26px 0;
    background: #f2e5ea;
}

/* FORM */

.edit-profil-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px;
}

.edit-profil-group {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 8px;
}

.edit-profil-group label {
    color: #59454f;
    font-size: 12px;
    font-weight: 700;
}

.edit-profil-group input,
.edit-profil-group textarea {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 12px 14px;
    color: #49343e;
    background: #ffffff;
    border: 1px solid #eadde3;
    border-radius: 9px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
    transition: 0.2s ease;
}

.edit-profil-group input {
    min-height: 44px;
}

.edit-profil-group textarea {
    resize: vertical;
    line-height: 1.7;
}

.edit-profil-group input:focus,
.edit-profil-group textarea:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, 0.09);
}

.edit-profil-group input::placeholder,
.edit-profil-group textarea::placeholder {
    color: #b5a5ad;
}

.edit-profil-group small {
    color: #99858e;
    font-size: 10px;
    line-height: 1.6;
}

.edit-profil-full {
    grid-column: 1 / -1;
}

/* TOMBOL */

.edit-profil-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 11px;
    margin-top: 27px;
    padding-top: 22px;
    border-top: 1px solid #f2e5ea;
}

.edit-profil-cancel,
.edit-profil-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 19px;
    border: none;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s ease;
}

.edit-profil-cancel {
    color: #76646d;
    background: #f5f1f3;
}

.edit-profil-cancel:hover {
    color: #49343e;
    background: #eee7eb;
}

.edit-profil-save {
    color: #ffffff;
    background: #d95791;
}

.edit-profil-save:hover {
    color: #ffffff;
    background: #c4477f;
}

/* PESAN */

.edit-profil-alert {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 18px;
    padding: 13px 16px;
    color: #ad426e;
    background: #fff0f6;
    border: 1px solid #f2d5e2;
    border-radius: 10px;
    font-size: 12px;
}

/* TABLET */

@media (max-width: 768px) {
    .edit-profil-page {
        max-width: 100%;
    }

    .edit-profil-heading h1 {
        font-size: 21px;
    }

    .edit-profil-card {
        padding: 22px;
    }
}

/* HP */

@media (max-width: 576px) {
    .edit-profil-heading {
        margin-bottom: 17px;
    }

    .edit-profil-heading h1 {
        font-size: 19px;
    }

    .edit-profil-heading p {
        font-size: 12px;
    }

    .edit-profil-card {
        padding: 17px;
        border-radius: 13px;
    }

    .edit-profil-header {
        align-items: flex-start;
        gap: 14px;
    }

    .edit-profil-header img {
        width: 76px;
        height: 76px;
    }

    .edit-profil-foto-info h3 {
        font-size: 14px;
    }

    .edit-profil-foto-info p {
        font-size: 10px;
    }

    .edit-profil-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 17px;
    }

    .edit-profil-full {
        grid-column: auto;
    }

    .edit-profil-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .edit-profil-cancel,
    .edit-profil-save {
        width: 100%;
        box-sizing: border-box;
    }
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    if (!inputFoto || !previewFoto) {
        return;
    }

    inputFoto.addEventListener('change', function () {

        const file = this.files && this.files[0];

        if (!file) {
            return;
        }

        const tipeDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!tipeDiizinkan.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
    });

});
</script>
