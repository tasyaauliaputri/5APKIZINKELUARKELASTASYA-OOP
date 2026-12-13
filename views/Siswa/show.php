
<?php

$dataSiswa = isset($dataSiswa) && is_array($dataSiswa)
    ? $dataSiswa
    : [];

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

$idSiswa = (int) ($dataSiswa['idsiswa'] ?? 0);

$nama = $dataSiswa['nama']
    ?? $dataSiswa['namasiswa']
    ?? 'Akun tidak tersedia';

$username = $dataSiswa['username'] ?? '-';
$idUser = $dataSiswa['iduser'] ?? '-';
$kelas = $dataSiswa['namakelas'] ?? '-';

?>

<style>
    .detail-siswa-container {
        width: 100%;
        padding: 25px 0;
    }

    .detail-siswa-card {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        padding: 28px;
        background: #ffffff;
        border: 1px solid #f0dce6;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(180, 80, 120, .06);
    }

    .detail-siswa-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 20px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f3e3eb;
    }

    .detail-siswa-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #fce4ef;
        color: #c4477f;
        font-size: 22px;
    }

    .detail-siswa-header h4 {
        margin: 0 0 5px;
        color: #c4477f;
        font-size: 20px;
        font-weight: 700;
    }

    .detail-siswa-header p {
        margin: 0;
        color: #927b88;
        font-size: 12px;
    }

    .detail-siswa-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .detail-info-item {
        padding: 16px;
        background: #fff8fb;
        border: 1px solid #f4e2eb;
        border-radius: 11px;
        min-width: 0;
    }

    .detail-info-item.full {
        grid-column: 1 / -1;
    }

    .detail-info-label {
        display: block;
        margin-bottom: 7px;
        color: #927b88;
        font-size: 11px;
        font-weight: 600;
    }

    .detail-info-value {
        display: block;
        color: #49333f;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-siswa-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 23px;
        margin-top: 22px;
        border-top: 1px solid #f3e3eb;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-detail-edit {
        background: #d95791;
        color: #ffffff;
    }

    .btn-detail-edit:hover {
        background: #bd4278;
        color: #ffffff;
    }

    .btn-detail-kembali {
        background: #ffffff;
        color: #c4477f;
        border: 1px solid #edcddd;
    }

    .btn-detail-kembali:hover {
        background: #fce4ef;
        color: #a92f68;
    }

    @media (max-width: 768px) {
        .detail-siswa-container {
            padding: 15px 0;
        }

        .detail-siswa-card {
            padding: 18px 14px;
            border-radius: 13px;
        }

        .detail-siswa-info {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .detail-info-item.full {
            grid-column: auto;
        }

        .detail-siswa-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-detail {
            width: 100%;
        }
    }
</style>

<div class="detail-siswa-container">

    <div class="detail-siswa-card">

        <!-- HEADER -->

        <div class="detail-siswa-header">

            <div class="detail-siswa-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h4>Detail Data Siswa</h4>

                <p>
                    Informasi lengkap data siswa IzinLink.
                </p>
            </div>

        </div>

        <!-- INFORMASI SISWA -->

        <div class="detail-siswa-info">

            <div class="detail-info-item">

                <span class="detail-info-label">
                    ID Siswa
                </span>

                <span class="detail-info-value">
                    <?= $e($dataSiswa['idsiswa'] ?? '-'); ?>
                </span>

            </div>

            <div class="detail-info-item">

                <span class="detail-info-label">
                    ID Pengguna
                </span>

                <span class="detail-info-value">
                    <?= $e($idUser); ?>
                </span>

            </div>

            <div class="detail-info-item full">

                <span class="detail-info-label">
                    Nama Siswa
                </span>

                <span class="detail-info-value">
                    <?= $e($nama); ?>
                </span>

            </div>

            <div class="detail-info-item">

                <span class="detail-info-label">
                    Username
                </span>

                <span class="detail-info-value">
                    <?= $e($username); ?>
                </span>

            </div>

            <div class="detail-info-item">

                <span class="detail-info-label">
                    Kelas
                </span>

                <span class="detail-info-value">
                    <?= $e($kelas); ?>
                </span>

            </div>

        </div>

        <!-- TOMBOL AKSI -->

        <div class="detail-siswa-actions">

            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=editsiswa&id=<?= $idSiswa; ?>"
                class="btn-detail btn-detail-edit"
            >
                <i class="bi bi-pencil-square"></i>
                Edit Siswa
            </a>

            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=siswa"
                class="btn-detail btn-detail-kembali"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </div>

</div>
