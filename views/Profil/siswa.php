
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
$basePath = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);

$dataProfil = $dataProfil ?? $dataSiswa ?? [];

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$nama = trim((string) (
    $dataProfil['nama']
    ?? $dataProfil['nama_lengkap']
    ?? $_SESSION['namasiswa']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? 'Siswa'
));

$username = $dataProfil['username'] ?? $_SESSION['username'] ?? '-';

$kelas = $dataProfil['namakelas']
    ?? $dataProfil['nama_kelas']
    ?? $dataProfil['kelas']
    ?? '-';

$nohp = $dataProfil['nohp']
    ?? $dataProfil['telepon']
    ?? $dataProfil['nomor_hp']
    ?? '-';

$alamat = $dataProfil['alamat'] ?? '-';

$foto = trim((string) (
    $dataProfil['foto']
    ?? $_SESSION['foto']
    ?? ''
));

$fotoUrl = $baseUrl . '/assets/images/user/default.png';

if ($foto !== '') {
    $foto = str_replace('\\', '/', $foto);
    $foto = ltrim($foto, '/');

    $kemungkinanFoto = [];

    if (strpos($foto, 'assets/') === 0) {
        $kemungkinanFoto[] = $foto;
    } else {
        $kemungkinanFoto[] = 'assets/images/siswa/' . $foto;
        $kemungkinanFoto[] = 'assets/image/siswa/' . $foto;
        $kemungkinanFoto[] = 'assets/images/user/' . $foto;
    }

    foreach ($kemungkinanFoto as $lokasiFoto) {
        if (is_file($basePath . '/' . $lokasiFoto)) {
            $fotoUrl = $baseUrl . '/' . $lokasiFoto;
            break;
        }
    }
}

$pesan = $_GET['pesan'] ?? '';

?>

<div class="profil-siswa-wrapper">

    <div class="profil-siswa-heading">
        <div>
            <h1>Profil Saya</h1>
            <p>Informasi akun dan identitas siswa IzinLink.</p>
        </div>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="profil-alert profil-alert-sukses">
            Profil berhasil diperbarui.
        </div>
    <?php elseif ($pesan !== ''): ?>
        <div class="profil-alert">
            Terjadi kendala saat memproses profil.
        </div>
    <?php endif; ?>

    <div class="profil-siswa-card">

        <div class="profil-siswa-header">

            <img
                src="<?= $e($fotoUrl); ?>"
                alt="Foto Profil Siswa"
                class="profil-siswa-foto"
                onerror="this.onerror=null;this.src='<?= $e($baseUrl); ?>/assets/images/user/default.png';"
            >

            <div class="profil-siswa-identitas">
                <h2><?= $e($nama); ?></h2>
                <p><?= $e($username); ?></p>

                <span class="profil-siswa-role">
                    <i class="bi bi-check-circle-fill"></i>
                    Siswa
                </span>
            </div>

        </div>

        <div class="profil-siswa-divider"></div>

        <h3 class="profil-info-title">
            <i class="bi bi-person-vcard"></i>
            Informasi Profil
        </h3>

        <div class="profil-info-grid">

            <div class="profil-info-item">
                <span>Nama Lengkap</span>
                <strong><?= $e($nama); ?></strong>
            </div>

            <div class="profil-info-item">
                <span>Username</span>
                <strong><?= $e($username); ?></strong>
            </div>

            <div class="profil-info-item">
                <span>Kelas</span>
                <strong><?= $e($kelas); ?></strong>
            </div>

            <div class="profil-info-item">
                <span>Hak Akses</span>
                <strong>Siswa</strong>
            </div>

            <div class="profil-info-item">
                <span>Nomor HP</span>
                <strong><?= $e($nohp); ?></strong>
            </div>

            <div class="profil-info-item">
                <span>Alamat</span>
                <strong><?= $e($alamat); ?></strong>
            </div>

        </div>

        <div class="profil-siswa-actions">
            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=editprofilsiswa"
                class="profil-siswa-button"
            >
                <i class="bi bi-pencil-square"></i>
                Edit Profil
            </a>
        </div>

    </div>

</div>

<style>
.profil-siswa-wrapper {
    width: 100%;
    max-width: 1100px;
    margin: 25px auto;
    box-sizing: border-box;
}

.profil-siswa-heading {
    margin-bottom: 24px;
}

.profil-siswa-heading h1 {
    margin: 0 0 8px;
    color: #c65380;
    font-size: 27px;
    font-weight: 700;
}

.profil-siswa-heading p {
    margin: 0;
    color: #888;
    font-size: 14px;
}

.profil-siswa-card {
    width: 100%;
    padding: 30px;
    background: #fff;
    border: 1px solid #f5dce7;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(198, 83, 128, .07);
    box-sizing: border-box;
}

.profil-siswa-header {
    display: flex;
    align-items: center;
    gap: 22px;
}

.profil-siswa-foto {
    width: 105px;
    height: 105px;
    flex-shrink: 0;
    object-fit: cover;
    border: 4px solid #f8dce8;
    border-radius: 50%;
}

.profil-siswa-identitas {
    min-width: 0;
}

.profil-siswa-identitas h2 {
    margin: 0 0 7px;
    color: #49333f;
    font-size: 20px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.profil-siswa-identitas p {
    margin: 0;
    color: #888;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.profil-siswa-role {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    padding: 7px 13px;
    border-radius: 20px;
    background: #e5f8ed;
    color: #267a49;
    font-size: 11px;
    font-weight: 700;
}

.profil-siswa-divider {
    height: 1px;
    margin: 28px 0;
    background: #f3e2e9;
}

.profil-info-title {
    margin: 0 0 20px;
    color: #49333f;
    font-size: 16px;
    font-weight: 700;
}

.profil-info-title i {
    margin-right: 7px;
    color: #c65380;
}

.profil-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.profil-info-item {
    min-width: 0;
    padding: 17px;
    background: #fffafd;
    border: 1px solid #f0dce6;
    border-radius: 11px;
}

.profil-info-item span {
    display: block;
    margin-bottom: 8px;
    color: #888;
    font-size: 11px;
}

.profil-info-item strong {
    display: block;
    color: #49333f;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.profil-siswa-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 25px;
}

.profil-siswa-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 9px;
    background: #d95791;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.profil-siswa-button:hover {
    background: #c65380;
    color: #fff;
}

.profil-alert {
    margin-bottom: 18px;
    padding: 13px 16px;
    border: 1px solid #f3d4e2;
    border-radius: 9px;
    background: #fff0f6;
    color: #b94c79;
    font-size: 13px;
}

.profil-alert-sukses {
    border-color: #ccebd7;
    background: #effaf3;
    color: #267a49;
}

@media (max-width: 768px) {
    .profil-siswa-wrapper {
        margin: 20px auto;
    }

    .profil-siswa-heading h1 {
        font-size: 22px;
    }

    .profil-siswa-card {
        padding: 20px;
    }

    .profil-siswa-foto {
        width: 82px;
        height: 82px;
    }

    .profil-info-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .profil-siswa-actions {
        display: block;
    }

    .profil-siswa-button {
        width: 100%;
        box-sizing: border-box;
    }
}

@media (max-width: 420px) {
    .profil-siswa-card {
        padding: 16px;
    }

    .profil-siswa-header {
        gap: 14px;
    }

    .profil-siswa-foto {
        width: 65px;
        height: 65px;
    }

    .profil-siswa-identitas h2 {
        font-size: 16px;
    }
}
</style>
