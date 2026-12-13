
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$judulHalaman = $judulHalaman ?? 'IzinLink';
$namaAplikasi = 'IzinLink';

$e = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="IzinLink - Sistem Informasi Izin Keluar Kelas SMKN 1 Karang Baru">

    <title><?= $e($judulHalaman); ?> | <?= $e($namaAplikasi); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --pink-utama: #d95791;
            --pink-gelap: #c65380;
            --pink-muda: #fff0f6;
            --pink-latar: #fff8fb;
            --putih: #ffffff;
            --teks: #65485a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--pink-latar);
            color: var(--teks);
            font-family: 'Poppins', sans-serif;
        }

        main {
            flex: 1;
        }

        a {
            transition: .2s ease;
        }

        .izin-content {
            padding: 25px;
            min-width: 0;
        }

        .izin-layout {
            display: flex;
            align-items: stretch;
            min-height: calc(100vh - 140px);
        }

        @media(max-width:768px) {
            .izin-layout {
                flex-direction: column;
            }

            .izin-content {
                padding: 18px 14px;
            }
        }
    </style>
</head>

<body>
