
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
$halamanAktif = $_GET['halaman'] ?? 'dashboardadmin';

$namaPengguna = $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? $_SESSION['namasiswa']
    ?? 'Pengguna';

$role = strtolower($_SESSION['role'] ?? 'pengguna');

$e = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);
?>

<style>
    .izin-user-navbar {
        background: #ffffff;
        border-bottom: 1px solid #f2dce6;
        min-height: 68px;
        padding: 10px 22px;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .izin-navbar-brand {
        color: #c65380;
        font-size: 21px;
        font-weight: 800;
        text-decoration: none;
    }

    .izin-navbar-brand:hover {
        color: #d95791;
    }

    .izin-navbar-user {
        color: #70485b;
        font-size: 14px;
        font-weight: 600;
    }

    .izin-navbar-role {
        color: #c65380;
        background: #fff0f6;
        border-radius: 20px;
        padding: 5px 11px;
        font-size: 12px;
        text-transform: capitalize;
    }

    .izin-navbar-logout {
        color: #c65380;
        border: 1px solid #d95791;
        border-radius: 9px;
        padding: 8px 13px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .izin-navbar-logout:hover {
        background: #d95791;
        color: white;
    }

    @media(max-width:576px) {
        .izin-user-navbar {
            padding: 10px 12px;
        }

        .izin-navbar-brand {
            font-size: 18px;
        }

        .izin-navbar-user {
            display: none;
        }
    }
</style>

<nav class="navbar izin-user-navbar">
    <div class="container-fluid">

        <a class="izin-navbar-brand"
            href="<?= $e($baseUrl); ?>/index.php?halaman=dashboard<?= $e($role); ?>">
            IzinLink
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="izin-navbar-user">
                <?= $e($namaPengguna); ?>
            </span>

            <span class="izin-navbar-role">
                <?= $e($role); ?>
            </span>

            <a href="<?= $e($baseUrl); ?>/index.php?halaman=logout"
                class="izin-navbar-logout"
                onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                Keluar
            </a>

        </div>
    </div>
</nav>
