
<?php

$dataUser = isset($dataUser) && is_array($dataUser)
    ? $dataUser
    : (isset($dataProfil) && is_array($dataProfil) ? $dataProfil : []);

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$nama = $dataUser['nama']
    ?? $dataUser['nama_lengkap']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? 'Guru';

$username = $dataUser['username']
    ?? $_SESSION['username']
    ?? '-';

$foto = $dataUser['foto']
    ?? $_SESSION['foto']
    ?? 'assets/images/user/default.png';

$nohp = $dataUser['nohp']
    ?? $dataUser['nomor_hp']
    ?? '';

$alamat = $dataUser['alamat'] ?? '';

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$fotoUrl = $foto;

if (
    $foto !== '' &&
    !preg_match('/^(https?:\/\/|data:)/i', $foto) &&
    strpos($foto, '/') !== 0
) {
    $fotoUrl = $baseUrl . '/' . ltrim($foto, '/');
}

?>

<style>
    .profil-guru-page {
        width: 100%;
        max-width: 100%;
        color: #49343e;
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    }

    .profil-guru-page *,
    .profil-guru-page *::before,
    .profil-guru-page *::after {
        box-sizing: border-box;
    }

    /* JUDUL HALAMAN */

    .profil-guru-heading {
        margin-bottom: 23px;
    }

    .profil-guru-heading h1 {
        margin: 0;
        color: #49343e;
        font-size: 24px;
        font-weight: 800;
    }

    .profil-guru-heading p {
        margin: 7px 0 0;
        color: #927d87;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.6;
    }

    /* KARTU PROFIL */

    .profil-guru-card {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        padding: 28px 30px;
        background: #fff;
        border: 1px solid #f1e1e9;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(120, 65, 90, .035);
    }

    .profil-guru-header {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .profil-guru-foto {
        width: 100px;
        height: 100px;
        flex-shrink: 0;
        object-fit: cover;
        border: 4px solid #f8dce8;
        border-radius: 50%;
        background: #fff8fb;
    }

    .profil-guru-identitas {
        min-width: 0;
    }

    .profil-guru-identitas h2 {
        margin: 0 0 10px;
        color: #49343e;
        font-size: 20px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .profil-guru-role {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 30px;
        background: #fff0f6;
        color: #bd4278;
        font-size: 12px;
        font-weight: 800;
    }

    .profil-guru-divider {
        height: 1px;
        margin: 25px 0;
        background: #f1e1e9;
    }

    /* INFORMASI PROFIL */

    .profil-guru-detail {
        display: flex;
        flex-direction: column;
    }

    .profil-guru-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        padding: 16px 5px;
        border-bottom: 1px solid #f4e9ee;
    }

    .profil-guru-item:last-child {
        border-bottom: none;
    }

    .profil-guru-item span {
        color: #927d87;
        font-size: 13px;
        font-weight: 600;
    }

    .profil-guru-item strong {
        max-width: 65%;
        color: #49343e;
        font-size: 13px;
        font-weight: 800;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* TOMBOL */

    .profil-guru-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 22px;
        margin-top: 20px;
        border-top: 1px solid #f4e9ee;
    }

    .profil-guru-button {
        min-height: 42px;
        padding: 10px 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #d95791;
        border-radius: 9px;
        background: #d95791;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .profil-guru-button:hover {
        border-color: #bd4278;
        background: #bd4278;
        color: #fff;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .profil-guru-heading h1 {
            font-size: 21px;
        }

        .profil-guru-card {
            padding: 21px 17px;
        }

        .profil-guru-header {
            gap: 15px;
        }

        .profil-guru-foto {
            width: 82px;
            height: 82px;
        }

        .profil-guru-identitas h2 {
            font-size: 17px;
        }

        .profil-guru-item {
            gap: 12px;
        }
    }

    @media (max-width: 480px) {
        .profil-guru-item {
            flex-direction: column;
            gap: 7px;
        }

        .profil-guru-item strong {
            max-width: 100%;
            text-align: left;
        }

        .profil-guru-actions {
            justify-content: stretch;
        }

        .profil-guru-button {
            width: 100%;
        }
    }
</style>

<div class="profil-guru-page">

    <div class="profil-guru-heading">
        <h1>Profil Guru</h1>
        <p>Informasi akun guru IzinLink.</p>
    </div>

    <section class="profil-guru-card">

        <div class="profil-guru-header">

            <img
                src="<?= $e($fotoUrl) ?>"
                alt="Foto Profil <?= $e($nama) ?>"
                class="profil-guru-foto"
                onerror="this.onerror=null;this.src='<?= $e($baseUrl) ?>/assets/images/user/default.png';"
            >

            <div class="profil-guru-identitas">
                <h2><?= $e($nama) ?></h2>

                <span class="profil-guru-role">
                    <i class="bi bi-person-badge"></i>
                    Guru
                </span>
            </div>

        </div>

        <div class="profil-guru-divider"></div>

        <div class="profil-guru-detail">

            <div class="profil-guru-item">
                <span>Nama Lengkap</span>
                <strong><?= $e($nama) ?></strong>
            </div>

            <div class="profil-guru-item">
                <span>Username</span>
                <strong><?= $e($username) ?></strong>
            </div>

            <div class="profil-guru-item">
                <span>Hak Akses</span>
                <strong>Guru</strong>
            </div>

            <div class="profil-guru-item">
                <span>Nomor HP</span>
                <strong><?= $nohp !== '' ? $e($nohp) : '-' ?></strong>
            </div>

            <div class="profil-guru-item">
                <span>Alamat</span>
                <strong><?= $alamat !== '' ? $e($alamat) : '-' ?></strong>
            </div>

        </div>

        <div class="profil-guru-actions">
            <a
                href="index.php?halaman=editprofilguru"
                class="profil-guru-button"
            >
                <i class="bi bi-pencil-square"></i>
                Edit Profil
            </a>
        </div>

    </section>

</div>
