
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| DATA PENGGUNA
|--------------------------------------------------------------------------
*/

$namaPengguna = trim((string) (
    $_SESSION['namauser']
    ?? $_SESSION['nama_lengkap']
    ?? $_SESSION['nama']
    ?? $_SESSION['namasiswa']
    ?? 'Pengguna'
));

if ($namaPengguna === '') {
    $namaPengguna = 'Pengguna';
}

/*
|--------------------------------------------------------------------------
| ROLE PENGGUNA
|--------------------------------------------------------------------------
*/

$rolePengguna = strtolower(trim((string) (
    $_SESSION['role']
    ?? $_SESSION['level']
    ?? $_SESSION['hak_akses']
    ?? 'siswa'
)));

$aliasRole = [
    'guru piket'    => 'guru',
    'administrator' => 'admin',
    'murid'         => 'siswa'
];

$rolePengguna = $aliasRole[$rolePengguna] ?? $rolePengguna;
$roleTampil = ucfirst($rolePengguna);

/*
|--------------------------------------------------------------------------
| URL APLIKASI
|--------------------------------------------------------------------------
*/

if (defined('BASE_URL')) {
    $baseUrl = rtrim(BASE_URL, '/');
} else {
    $scriptName = str_replace(
        '\\',
        '/',
        $_SERVER['SCRIPT_NAME'] ?? ''
    );

    $baseUrl = rtrim(dirname($scriptName), '/');

    if ($baseUrl === '.' || $baseUrl === '/') {
        $baseUrl = '';
    }
}

/*
|--------------------------------------------------------------------------
| FOTO PROFIL
|--------------------------------------------------------------------------
*/

$fotoPengguna = trim((string) (
    $_SESSION['foto'] ?? ''
));

$fotoDefault = $baseUrl . '/assets/images/user/default.png';

if ($fotoPengguna === '') {
    $fotoUrl = $fotoDefault;
} elseif (
    preg_match('~^(https?://|data:)~i', $fotoPengguna)
) {
    $fotoUrl = $fotoPengguna;
} elseif (strpos($fotoPengguna, '//') === 0) {
    $fotoUrl = $fotoPengguna;
} elseif (strpos($fotoPengguna, '/') === 0) {
    $fotoUrl = $fotoPengguna;
} else {
    $fotoUrl = $baseUrl . '/' . ltrim($fotoPengguna, '/');
}

/*
|--------------------------------------------------------------------------
| FUNGSI ESCAPE
|--------------------------------------------------------------------------
*/

$eNavbar = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<div class="izin-navbar">

    <!-- IDENTITAS APLIKASI -->
    <div class="izin-navbar-brand">

        <span class="izin-navbar-brand-icon">
            <i class="bi bi-grid-fill"></i>
        </span>

        <div class="izin-navbar-brand-text">

            <span class="izin-navbar-title">
                IzinLink
            </span>

            <span class="izin-navbar-subtitle">
                Sistem Informasi Izin Keluar Kelas
            </span>

        </div>

    </div>

    <!-- IDENTITAS PENGGUNA -->
    <div class="izin-navbar-user">

        <div class="izin-navbar-user-text">

            <span class="izin-navbar-user-name">
                <?= $eNavbar($namaPengguna); ?>
            </span>

            <span class="izin-navbar-user-role">
                <?= $eNavbar($roleTampil); ?>
            </span>

        </div>

        <img
            src="<?= $eNavbar($fotoUrl); ?>"
            data-fallback="<?= $eNavbar($fotoDefault); ?>"
            alt="Foto Profil <?= $eNavbar($namaPengguna); ?>"
            class="izin-navbar-user-photo"
            onerror="this.onerror=null;this.src=this.dataset.fallback;"
        >

    </div>

</div>

<style>
/*
|--------------------------------------------------------------------------
| NAVBAR IZINLINK
|--------------------------------------------------------------------------
*/

.izin-navbar,
.izin-navbar * {
    box-sizing: border-box;
}

.izin-navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;

    width: 100%;
    max-width: 100%;
    min-width: 0;
    min-height: 76px;

    margin: 0;
    padding: 13px 24px;

    gap: 16px;

    background: #ffffff;
    border: 1px solid #f5dce8;
    border-radius: 15px;

    box-shadow: 0 3px 12px rgba(196, 71, 127, 0.04);

    position: relative;
    z-index: 10;

    font-family: 'Poppins', sans-serif;
}

/*
|--------------------------------------------------------------------------
| BRAND
|--------------------------------------------------------------------------
*/

.izin-navbar-brand {
    display: flex;
    align-items: center;

    gap: 12px;

    flex: 1 1 auto;
    min-width: 0;
}

.izin-navbar-brand-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 42px;
    flex: 0 0 42px;

    color: #c4477f;
    background: #fff0f6;

    border: 1px solid #f8dce8;
    border-radius: 12px;

    font-size: 19px;
}

.izin-navbar-brand-text {
    display: flex;
    flex-direction: column;

    gap: 4px;
    min-width: 0;
}

.izin-navbar-title {
    color: #49343e;

    font-size: 18px;
    font-weight: 800;
    line-height: 1.2;
}

.izin-navbar-subtitle {
    color: #987c89;

    font-size: 10px;
    font-weight: 600;
    line-height: 1.4;

    overflow-wrap: anywhere;
}

/*
|--------------------------------------------------------------------------
| PENGGUNA
|--------------------------------------------------------------------------
*/

.izin-navbar-user {
    display: flex;
    align-items: center;
    justify-content: flex-end;

    gap: 10px;

    flex: 0 0 auto;
    min-width: 0;
}

.izin-navbar-user-text {
    display: flex;
    flex-direction: column;
    align-items: flex-end;

    gap: 4px;

    min-width: 0;
    max-width: 190px;
}

.izin-navbar-user-name {
    max-width: 100%;

    color: #49343e;

    font-size: 12px;
    font-weight: 800;
    text-align: right;

    overflow-wrap: anywhere;
}

.izin-navbar-user-role {
    color: #987c89;

    font-size: 10px;
    font-weight: 600;
}

.izin-navbar-user-photo {
    display: block;

    width: 42px;
    height: 42px;
    flex: 0 0 42px;

    object-fit: cover;
    object-position: center;

    border: 2px solid #f5c9dc;
    border-radius: 50%;

    background: #fff0f6;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE TABLET DAN HP
|--------------------------------------------------------------------------
*/

@media (max-width: 900px) {

    .izin-navbar {
        min-height: 68px;
        padding: 11px 14px;
        border-radius: 12px;
    }

    .izin-navbar-brand {
        gap: 10px;
    }

    .izin-navbar-brand-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        font-size: 17px;
    }

    .izin-navbar-title {
        font-size: 16px;
    }

    .izin-navbar-subtitle {
        font-size: 9px;
    }

    .izin-navbar-user-name {
        font-size: 11px;
    }
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE HP KECIL
|--------------------------------------------------------------------------
*/

@media (max-width: 380px) {

    .izin-navbar {
        gap: 8px;
        padding: 10px;
    }

    .izin-navbar-brand {
        gap: 7px;
    }

    .izin-navbar-brand-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 15px;
    }

    .izin-navbar-title {
        font-size: 14px;
    }

    .izin-navbar-subtitle {
        font-size: 8px;
    }

    .izin-navbar-user {
        gap: 6px;
    }

    .izin-navbar-user-text {
        max-width: 95px;
    }

    .izin-navbar-user-name {
        font-size: 10px;
    }

    .izin-navbar-user-role {
        font-size: 9px;
    }

    .izin-navbar-user-photo {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
    }
}
</style>
