<?php
$kelas = $kelas ?? $dataKelas ?? [];

$idKelas = $kelas['idkelas'] ?? '';
$namaKelas = $kelas['namakelas'] ?? '';

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$basePath = defined('BASE_PATH')
    ? BASE_PATH
    : dirname(__DIR__, 2);
?>

<style>
    .detail-kelas-layout {
        display: flex;
        width: 100%;
        min-height: 100vh;
        align-items: flex-start;
        background: #fff8fb;
    }

    .detail-kelas-layout > .izin-sidebar {
        flex: 0 0 255px;
        width: 255px;
        min-width: 255px;
    }

    .detail-kelas-main {
        flex: 1;
        width: calc(100% - 255px);
        min-width: 0;
        min-height: 100vh;
        background: #fff8fb;
    }

    .detail-kelas-content {
        width: 100%;
        max-width: 1500px;
        padding: 30px;
        margin: auto;
        box-sizing: border-box;
    }

    .detail-kelas-page {
        width: 100%;
        max-width: 1000px;
        margin: 35px auto;
    }

    .detail-kelas-heading {
        margin-bottom: 25px;
    }

    .detail-kelas-heading h2 {
        margin: 0 0 10px;
        color: #c4477f;
        font-size: 30px;
        font-weight: 700;
    }

    .detail-kelas-heading p {
        margin: 0;
        color: #806b78;
        font-size: 16px;
    }

    .detail-kelas-card {
        width: 100%;
        padding: 35px;
        background: #fff;
        border: 1px solid #f0dce6;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(160, 65, 112, 0.07);
        box-sizing: border-box;
    }

    .detail-kelas-card h3 {
        margin: 0 0 25px;
        color: #49333f;
        font-size: 22px;
        font-weight: 700;
    }

    .detail-kelas-info {
        display: grid;
        grid-template-columns: 220px 1fr;
        border: 1px solid #f0dce6;
        border-radius: 12px;
        overflow: hidden;
    }

    .detail-kelas-label,
    .detail-kelas-value {
        min-height: 65px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        box-sizing: border-box;
        font-size: 17px;
    }

    .detail-kelas-label {
        background: #fff1f7;
        color: #a92f68;
        font-weight: 700;
        border-bottom: 1px solid #f0dce6;
    }

    .detail-kelas-value {
        background: #fff;
        color: #49333f;
        font-weight: 500;
        border-bottom: 1px solid #f0dce6;
    }

    .detail-kelas-label:nth-last-child(2),
    .detail-kelas-value:last-child {
        border-bottom: none;
    }

    .detail-kelas-actions {
        display: flex;
        gap: 14px;
        margin-top: 30px;
    }

    .detail-kelas-actions a {
        min-height: 50px;
        padding: 0 25px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        box-sizing: border-box;
    }

    .detail-kelas-edit {
        color: #fff;
        background: #c4477f;
    }

    .detail-kelas-edit:hover {
        background: #a92f68;
    }

    .detail-kelas-back {
        color: #c4477f;
        background: #fff;
        border: 1px solid #e8cbd9;
    }

    .detail-kelas-back:hover {
        background: #fff3f8;
    }

    @media (max-width: 1100px) {
        .detail-kelas-layout > .izin-sidebar {
            flex-basis: 220px;
            width: 220px;
            min-width: 220px;
        }

        .detail-kelas-main {
            width: calc(100% - 220px);
        }

        .detail-kelas-content {
            padding: 25px 20px;
        }
    }

    @media (max-width: 768px) {
        .detail-kelas-layout {
            display: block;
        }

        .detail-kelas-layout > .izin-sidebar {
            position: fixed;
        }

        .detail-kelas-main {
            width: 100%;
            min-height: 100vh;
        }

        .detail-kelas-content {
            padding: 75px 15px 25px;
        }

        .detail-kelas-page {
            margin: 15px auto;
        }

        .detail-kelas-heading h2 {
            font-size: 24px;
        }

        .detail-kelas-card {
            padding: 22px 17px;
        }

        .detail-kelas-card h3 {
            font-size: 19px;
        }

        .detail-kelas-info {
            grid-template-columns: 1fr;
        }

        .detail-kelas-label,
        .detail-kelas-value {
            min-height: 48px;
            padding: 13px 15px;
            font-size: 15px;
        }

        .detail-kelas-label {
            border-bottom: none;
        }

        .detail-kelas-actions {
            flex-direction: column;
        }

        .detail-kelas-actions a {
            width: 100%;
        }
    }
</style>

<div class="detail-kelas-layout">

    <?php require $basePath . '/views/component/user/sidebar.php'; ?>

    <main class="detail-kelas-main">

        <div class="detail-kelas-content">

            <?php require $basePath . '/views/component/user/navbar.php'; ?>

            <section class="detail-kelas-page">

                <div class="detail-kelas-heading">
                    <h2>Detail Data Kelas</h2>
                    <p>Informasi lengkap data kelas.</p>
                </div>

                <div class="detail-kelas-card">

                    <h3>Informasi Kelas</h3>

                    <div class="detail-kelas-info">

                        <div class="detail-kelas-label">
                            ID Kelas
                        </div>

                        <div class="detail-kelas-value">
                            <?= $e($idKelas) ?>
                        </div>

                        <div class="detail-kelas-label">
                            Nama Kelas
                        </div>

                        <div class="detail-kelas-value">
                            <?= $e($namaKelas) ?>
                        </div>

                    </div>

                    <div class="detail-kelas-actions">

                        <a
                            href="index.php?halaman=editkelas&id=<?= urlencode((string) $idKelas) ?>"
                            class="detail-kelas-edit"
                        >
                            <i class="bi bi-pencil-square"></i>
                            &nbsp; Edit Kelas
                        </a>

                        <a
                            href="index.php?halaman=kelas"
                            class="detail-kelas-back"
                        >
                            <i class="bi bi-arrow-left"></i>
                            &nbsp; Kembali
                        </a>

                    </div>

                </div>

            </section>

        </div>

    </main>

</div>