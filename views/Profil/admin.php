
<?php

$dataUser = $dataUser ?? $dataProfil ?? [];

$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$nama = $dataUser['nama']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? 'Administrator';

$username = $dataUser['username']
    ?? $_SESSION['username']
    ?? '-';

$foto = $dataUser['foto']
    ?? $_SESSION['foto']
    ?? 'assets/images/user/default.png';

$role = $dataUser['role']
    ?? $_SESSION['role']
    ?? 'admin';

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$basePath = defined('BASE_PATH')
    ? BASE_PATH
    : dirname(__DIR__, 2);

$fotoUrl = $baseUrl . '/' . ltrim($foto, '/');
$fotoDefault = $baseUrl . '/assets/images/user/default.png';

$sidebarFile = $basePath . '/views/component/user/sidebar.php';
$navbarFile = $basePath . '/views/component/user/navbar.php';

?>

<div class="profil-admin-layout">

    <?php
    if (file_exists($sidebarFile)) {
        require $sidebarFile;
    }
    ?>

    <div class="profil-admin-main">

        <header class="profil-admin-navbar">
            <?php
            if (file_exists($navbarFile)) {
                require $navbarFile;
            }
            ?>
        </header>

        <main class="profil-admin-content">

            <div class="profil-admin-wrapper">

                <div class="profil-admin-heading">
                    <h2>Profil Administrator</h2>
                    <p>Informasi akun administrator IzinLink.</p>
                </div>

                <section class="profil-admin-card">

                    <div class="profil-admin-identitas">

                        <img
                            src="<?= $e($fotoUrl); ?>"
                            alt="Foto Profil"
                            class="profil-admin-foto"
                            onerror="this.onerror=null;this.src='<?= $e($fotoDefault); ?>';"
                        >

                        <div class="profil-admin-nama">
                            <h3><?= $e($nama); ?></h3>

                            <span class="profil-admin-role">
                                <i class="bi bi-shield-check"></i>
                                Administrator
                            </span>
                        </div>

                    </div>

                    <div class="profil-admin-detail">

                        <div class="profil-admin-baris">
                            <div class="profil-admin-label">
                                <i class="bi bi-person"></i>
                                Nama Lengkap
                            </div>
                            <div class="profil-admin-value">
                                <?= $e($nama); ?>
                            </div>
                        </div>

                        <div class="profil-admin-baris">
                            <div class="profil-admin-label">
                                <i class="bi bi-person-badge"></i>
                                Username
                            </div>
                            <div class="profil-admin-value">
                                <?= $e($username); ?>
                            </div>
                        </div>

                        <div class="profil-admin-baris">
                            <div class="profil-admin-label">
                                <i class="bi bi-shield-lock"></i>
                                Hak Akses
                            </div>
                            <div class="profil-admin-value">
                                <?= $e(ucfirst($role)); ?>
                            </div>
                        </div>

                        <div class="profil-admin-baris">
                            <div class="profil-admin-label">
                                <i class="bi bi-telephone"></i>
                                Nomor HP
                            </div>
                            <div class="profil-admin-value">
                                <?= $e($dataUser['nohp'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="profil-admin-baris">
                            <div class="profil-admin-label">
                                <i class="bi bi-geo-alt"></i>
                                Alamat
                            </div>
                            <div class="profil-admin-value">
                                <?= $e($dataUser['alamat'] ?? '-'); ?>
                            </div>
                        </div>

                    </div>

                    <div class="profil-admin-actions">
                        <a
                            href="<?= $e($baseUrl); ?>/index.php?halaman=editprofiladmin"
                            class="profil-admin-tombol"
                        >
                            <i class="bi bi-pencil-square"></i>
                            Edit Profil
                        </a>
                    </div>

                </section>

            </div>

        </main>

    </div>

</div>

<style>
.profil-admin-layout {
    display: flex;
    width: 100%;
    min-height: 100vh;
    background: #fff8fb;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.profil-admin-main {
    flex: 1 1 0;
    min-width: 0;
    margin-left: 255px;
    width: calc(100% - 255px);
    box-sizing: border-box;
}

.profil-admin-navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    width: 100%;
}

.profil-admin-content {
    width: 100%;
    min-width: 0;
    padding: 24px 25px 30px;
    box-sizing: border-box;
}

.profil-admin-wrapper {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
}

.profil-admin-heading {
    margin: 0 0 22px;
}

.profil-admin-heading h2 {
    color: #c65380;
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 5px;
}

.profil-admin-heading p {
    color: #8b7881;
    font-size: 13px;
    margin: 0;
}

.profil-admin-card {
    width: 100%;
    max-width: 950px;
    padding: 27px;
    background: #fff;
    border: 1px solid #f3dce7;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(150, 80, 110, .05);
    box-sizing: border-box;
}

.profil-admin-identitas {
    display: flex;
    align-items: center;
    gap: 20px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f4e6ec;
}

.profil-admin-foto {
    width: 105px;
    height: 105px;
    flex: 0 0 105px;
    object-fit: cover;
    border: 4px solid #ffe5ef;
    border-radius: 50%;
    background: #fff8fb;
}

.profil-admin-nama h3 {
    color: #493943;
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 8px;
    overflow-wrap: anywhere;
}

.profil-admin-role {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    color: #c65380;
    background: #fff0f6;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.profil-admin-detail {
    padding-top: 10px;
}

.profil-admin-baris {
    display: grid;
    grid-template-columns: minmax(150px, 220px) minmax(0, 1fr);
    align-items: center;
    gap: 20px;
    padding: 16px 8px;
    border-bottom: 1px solid #f5eaf0;
}

.profil-admin-label {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #927786;
    font-size: 13px;
    font-weight: 600;
}

.profil-admin-label i {
    color: #d95791;
    font-size: 15px;
}

.profil-admin-value {
    color: #493943;
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.profil-admin-actions {
    padding-top: 22px;
}

.profil-admin-tombol {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 18px;
    color: #fff;
    background: #d95791;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.profil-admin-tombol:hover {
    color: #fff;
    background: #bd477b;
}

@media(max-width: 900px) {
    .profil-admin-main {
        margin-left: 0;
        width: 100%;
    }

    .profil-admin-content {
        padding: 20px 14px;
    }
}

@media(max-width: 600px) {
    .profil-admin-heading h2 {
        font-size: 21px;
    }

    .profil-admin-card {
        padding: 19px 16px;
    }

    .profil-admin-identitas {
        gap: 14px;
    }

    .profil-admin-foto {
        width: 78px;
        height: 78px;
        flex-basis: 78px;
    }

    .profil-admin-nama h3 {
        font-size: 17px;
    }

    .profil-admin-baris {
        grid-template-columns: 1fr;
        gap: 7px;
        padding: 13px 5px;
    }

    .profil-admin-value {
        padding-left: 24px;
    }

    .profil-admin-tombol {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>
