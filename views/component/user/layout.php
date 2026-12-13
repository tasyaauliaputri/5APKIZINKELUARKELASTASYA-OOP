
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| KONFIGURASI
|--------------------------------------------------------------------------
*/

$basePath = defined('BASE_PATH')
    ? BASE_PATH
    : dirname(__DIR__, 3);

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$role = strtolower(trim((string) ($_SESSION['role'] ?? '')));

$daftarAliasRole = [
    'administrator' => 'admin',
    'guru piket' => 'guru',
    'murid' => 'siswa',
];

$role = $daftarAliasRole[$role] ?? $role;

$kontenHalaman = $kontenHalaman ?? '';
$judulHalaman = $judulHalaman ?? 'IzinLink';
$deskripsiHalaman = $deskripsiHalaman ?? '';

/*
|--------------------------------------------------------------------------
| LOKASI KOMPONEN
|--------------------------------------------------------------------------
*/

$sidebarFile = __DIR__ . '/sidebar.php';
$navbarFile  = __DIR__ . '/navbar.php';
$footerFile  = __DIR__ . '/footer.php';

/*
|--------------------------------------------------------------------------
| VALIDASI HALAMAN
|--------------------------------------------------------------------------
*/

if (
    empty($kontenHalaman) ||
    !is_file($kontenHalaman)
) {
    http_response_code(404);
    $kontenHalaman = $basePath . '/views/404.php';
}

$eLayout = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="<?= $eLayout($deskripsiHalaman); ?>"
    >

    <title>
        <?= $eLayout($judulHalaman); ?> - IzinLink
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>

        /* =========================================
           PENGATURAN DASAR
        ========================================= */

        :root {
            --izin-sidebar-width: 255px;
            --izin-pink: #d95791;
            --izin-pink-dark: #c4477f;
            --izin-background: #fff8fb;
            --izin-white: #ffffff;
            --izin-text: #44333c;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
        }

        body {
            width: 100%;
            min-width: 0;
            min-height: 100vh;

            margin: 0;
            padding: 0;

            overflow-x: hidden;

            background: var(--izin-background);
            color: var(--izin-text);

            font-family: 'Poppins', sans-serif;
        }

        img {
            max-width: 100%;
        }

        /* =========================================
           SIDEBAR
        ========================================= */

        .izin-sidebar {
            position: fixed !important;

            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;

            width: 255px !important;
            min-width: 255px !important;
            max-width: 255px !important;

            height: 100vh !important;
            height: 100dvh !important;

            overflow: hidden !important;

            z-index: 1100 !important;
        }

        .izin-sidebar-menu {
            flex: 1 1 0;
            min-width: 0;
            min-height: 0;

            overflow-x: hidden;
            overflow-y: auto;

            overscroll-behavior: contain;
        }

        /* =========================================
           AREA KONTEN UTAMA
        ========================================= */

        .izin-layout-main {
            position: relative !important;

            display: flex !important;
            flex-direction: column !important;

            width: calc(100% - 255px) !important;
            min-width: 0 !important;
            max-width: calc(100% - 255px) !important;

            min-height: 100vh;
            min-height: 100dvh;

            margin-left: 255px !important;
            margin-right: 0 !important;

            padding: 0 !important;

            background: var(--izin-background);

            overflow-x: hidden;
        }

        /* =========================================
           NAVBAR
        ========================================= */

        .izin-layout-header {
            position: sticky;
            top: 0;

            z-index: 900;

            display: block;

            width: 100%;
            min-width: 0;
            max-width: 100%;

            margin: 0;
            padding: 18px 25px 0;

            background: var(--izin-background);
        }

        .izin-layout-header .izin-navbar {
            width: 100%;
            min-width: 0;
            max-width: 100%;

            margin: 0;
        }

        /* =========================================
           ISI HALAMAN
        ========================================= */

        .izin-layout-content {
            display: block;

            flex: 1 0 auto;

            width: 100%;
            min-width: 0;
            max-width: 100%;

            min-height: calc(100vh - 140px);

            margin: 0;
            padding: 20px 25px 28px;

            background: var(--izin-background);
        }

        .izin-layout-content > * {
            box-sizing: border-box;
            min-width: 0;
            max-width: 100%;
        }

        /* =========================================
           FOOTER
        ========================================= */

        .izin-layout-footer {
            display: block;

            flex: 0 0 auto;

            width: 100%;
            min-width: 0;
            max-width: 100%;

            margin: 0;
            padding: 18px 25px;

            background: var(--izin-white);

            border-top: 1px solid #f3e4eb;
        }

        /* =========================================
           TABEL DAN PEMBUNGKUS KONTEN
        ========================================= */

        .izin-layout-content .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
        }

        .izin-layout-content table {
            max-width: 100%;
        }

        /* =========================================
           LAPTOP DAN DESKTOP
        ========================================= */

        @media (min-width: 901px) {

            .izin-sidebar {
                left: 0 !important;
                width: 255px !important;
                min-width: 255px !important;
                max-width: 255px !important;
            }

            .izin-layout-main {
                width: calc(100% - 255px) !important;
                min-width: 0 !important;
                max-width: calc(100% - 255px) !important;

                margin-left: 255px !important;
                margin-right: 0 !important;
            }

            .izin-layout-header {
                padding: 18px 25px 0;
            }

            .izin-layout-content {
                padding: 20px 25px 28px;
            }

            .izin-layout-footer {
                padding: 18px 25px;
            }
        }

        /* =========================================
           TABLET DAN HP
        ========================================= */

        @media (max-width: 900px) {

            .izin-layout-main {
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;

                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .izin-layout-header {
                width: 100%;
                padding: 14px 16px 0;
            }

            .izin-layout-content {
                width: 100%;
                min-width: 0;

                padding: 18px 16px 22px;
            }

            .izin-layout-footer {
                width: 100%;
                padding: 15px 16px;
            }
        }

        /* =========================================
           HP KECIL
        ========================================= */

        @media (max-width: 576px) {

            .izin-layout-header {
                padding: 12px 12px 0;
            }

            .izin-layout-content {
                padding: 16px 12px 20px;
            }

            .izin-layout-footer {
                padding: 13px 12px;
            }
        }

        /* =========================================
           CETAK
        ========================================= */

        @media print {

            .izin-sidebar,
            .izin-layout-header,
            .izin-layout-footer {
                display: none !important;
            }

            .izin-layout-main {
                display: block;

                width: 100% !important;
                max-width: 100% !important;

                margin: 0 !important;
                padding: 0 !important;
            }

            .izin-layout-content {
                width: 100% !important;
                min-height: 0 !important;

                margin: 0 !important;
                padding: 0 !important;
            }
        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <?php
    if (is_file($sidebarFile)) {
        require $sidebarFile;
    }
    ?>

    <!-- AREA UTAMA -->

    <div class="izin-layout-main">

        <!-- NAVBAR -->

        <header class="izin-layout-header">

            <?php
            if (is_file($navbarFile)) {
                require $navbarFile;
            }
            ?>

        </header>

        <!-- ISI HALAMAN -->

        <main class="izin-layout-content">

            <?php
            if (is_file($kontenHalaman)) {
                require $kontenHalaman;
            } else {
                echo '<div class="alert alert-warning">';
                echo 'Halaman yang diminta tidak ditemukan.';
                echo '</div>';
            }
            ?>

        </main>

        <!-- FOOTER -->

        <footer class="izin-layout-footer">

            <?php
            if (is_file($footerFile)) {
                require $footerFile;
            }
            ?>

        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuSidebar = document.querySelector('.izin-sidebar-menu');

            if (!menuSidebar) {
                return;
            }

            const kunciScroll = 'izinlink_sidebar_scroll';

            const posisiTersimpan = sessionStorage.getItem(kunciScroll);

            if (posisiTersimpan !== null) {
                menuSidebar.scrollTop = Number(posisiTersimpan) || 0;
            }

            menuSidebar.addEventListener('scroll', function () {
                sessionStorage.setItem(
                    kunciScroll,
                    String(menuSidebar.scrollTop)
                );
            });

        });
    </script>

</body>
</html>
