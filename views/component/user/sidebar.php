
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* KONFIGURASI URL */

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($baseUrl === '.') {
    $baseUrl = '';
}

$halamanAktif = strtolower(trim($_GET['halaman'] ?? 'dashboardadmin'));

/* ROLE */

$role = strtolower(trim((string) (
    $_SESSION['role']
    ?? $_SESSION['level']
    ?? $_SESSION['hak_akses']
    ?? $_SESSION['tipe_user']
    ?? 'siswa'
)));

$aliasRole = [
    'administrator' => 'admin',
    'guru piket' => 'guru',
    'murid' => 'siswa'
];

$role = $aliasRole[$role] ?? $role;

/* DATA PENGGUNA */

$nama = $_SESSION['namauser']
    ?? $_SESSION['nama']
    ?? $_SESSION['namasiswa']
    ?? $_SESSION['nama_lengkap']
    ?? 'Pengguna';

$foto = $_SESSION['foto'] ?? '';

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

/* FOTO PROFIL */

$fotoDefault = $baseUrl . '/assets/images/user/default.png';
$fotoProfil = $fotoDefault;

if (!empty($foto)) {
    if (filter_var($foto, FILTER_VALIDATE_URL)) {
        $fotoProfil = $foto;
    } else {
        $fotoProfil = $baseUrl . '/' .
            ltrim(str_replace('\\', '/', $foto), '/');
    }
}

/* LOGO */

$logoIzinLink = $baseUrl . '/assets/images/logo/izinlink.png';

/* MENU ADMIN DAN GURU */

$menuAdminGuru = [
    [
        'judul' => 'Data Pengguna',
        'halaman' => 'user',
        'ikon' => 'bi-people-fill'
    ],
    [
        'judul' => 'Data Siswa',
        'halaman' => 'siswa',
        'ikon' => 'bi-person-vcard-fill'
    ],
    [
        'judul' => 'Data Kelas',
        'halaman' => 'kelas',
        'ikon' => 'bi-grid-fill'
    ],
    [
        'judul' => 'Pengajuan Izin',
        'halaman' => 'pengajuan',
        'ikon' => 'bi-file-earmark-text-fill'
    ],
    [
        'judul' => 'Laporan',
        'tipe' => 'dropdown',
        'ikon' => 'bi-clipboard-data-fill',
        'submenu' => [
            [
                'judul' => 'Laporan Harian',
                'halaman' => 'laporanharian',
                'ikon' => 'bi-calendar-day'
            ],
            [
                'judul' => 'Laporan Bulanan',
                'halaman' => 'laporanbulanan',
                'ikon' => 'bi-calendar-month'
            ],
            [
                'judul' => 'Laporan Tahunan',
                'halaman' => 'laporantahunan',
                'ikon' => 'bi-calendar-check'
            ]
        ]
    ]
];

/* MENU SESUAI ROLE */

if ($role === 'admin') {
    $menu = array_merge(
        [
            [
                'judul' => 'Dashboard',
                'halaman' => 'dashboardadmin',
                'ikon' => 'bi-house-door-fill'
            ]
        ],
        $menuAdminGuru,
        [
            [
                'judul' => 'Profil Saya',
                'halaman' => 'profiladmin',
                'ikon' => 'bi-person-circle'
            ],
            [
                'judul' => 'Edit Profil',
                'halaman' => 'editprofiladmin',
                'ikon' => 'bi-person-gear'
            ]
        ]
    );
} elseif ($role === 'guru') {
    $menu = array_merge(
        [
            [
                'judul' => 'Dashboard',
                'halaman' => 'dashboardguru',
                'ikon' => 'bi-house-door-fill'
            ]
        ],
        $menuAdminGuru,
        [
            [
                'judul' => 'Profil Saya',
                'halaman' => 'profilguru',
                'ikon' => 'bi-person-circle'
            ],
            [
                'judul' => 'Edit Profil',
                'halaman' => 'editprofilguru',
                'ikon' => 'bi-person-gear'
            ]
        ]
    );
} else {
    $menu = [
        [
            'judul' => 'Dashboard',
            'halaman' => 'dashboardsiswa',
            'ikon' => 'bi-house-door-fill'
        ],
        [
            'judul' => 'Ajukan Izin',
            'halaman' => 'tambahpengajuan',
            'ikon' => 'bi-file-earmark-plus-fill'
        ],
        [
            'judul' => 'Riwayat Pengajuan',
            'halaman' => 'riwayatpengajuan',
            'ikon' => 'bi-clock-history'
        ],
        [
            'judul' => 'Profil Saya',
            'halaman' => 'profilsiswa',
            'ikon' => 'bi-person-circle'
        ],
        [
            'judul' => 'Edit Profil',
            'halaman' => 'editprofilsiswa',
            'ikon' => 'bi-person-gear'
        ]
    ];
}

?>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<button
    type="button"
    class="tombol-menu-hp"
    onclick="bukaSidebarIzin()"
    aria-label="Buka menu"
>
    <i class="bi bi-list"></i>
</button>

<div
    class="izin-sidebar-overlay"
    id="izinSidebarOverlay"
    onclick="tutupSidebarIzin()"
></div>

<aside class="izin-sidebar" id="izinSidebar">

    <div class="izin-sidebar-brand">

        <img
            src="<?= $e($logoIzinLink) ?>"
            alt="Logo IzinLink"
            class="izin-logo"
            onerror="this.style.display='none'"
        >

        <div class="izin-brand-text">
            <h2>IzinLink</h2>
            <p>Sistem Informasi Izin Keluar Kelas</p>
        </div>

        <button
            type="button"
            class="tombol-tutup-hp"
            onclick="tutupSidebarIzin()"
            aria-label="Tutup menu"
        >
            <i class="bi bi-x-lg"></i>
        </button>

    </div>

    <div class="izin-sidebar-profil">

        <div class="izin-foto-wrapper">

            <img
                src="<?= $e($fotoProfil) ?>"
                alt="Foto Profil"
                class="izin-foto-profil"
                onerror="this.onerror=null;this.src='<?= $e($fotoDefault) ?>'"
            >

            <span class="izin-status-online"></span>

        </div>

        <div class="izin-profil-info">

            <div class="izin-nama-pengguna">
                <i class="bi bi-person-circle"></i>
                <span><?= $e($nama) ?></span>
            </div>

            <div class="izin-role-pengguna">
                <i class="bi bi-shield-check"></i>
                <span><?= $e(ucfirst($role)) ?></span>
            </div>

        </div>

    </div>

    <nav class="izin-sidebar-menu">

        <div class="izin-menu-heading">MENU UTAMA</div>

        <?php foreach ($menu as $item): ?>

            <?php if (($item['tipe'] ?? '') === 'dropdown'): ?>

                <?php
                $submenuAktif = false;

                foreach ($item['submenu'] as $sub) {
                    if ($halamanAktif === $sub['halaman']) {
                        $submenuAktif = true;
                        break;
                    }
                }
                ?>

                <div class="izin-dropdown <?= $submenuAktif ? 'terbuka' : '' ?>">

                    <button
                        type="button"
                        class="izin-menu-link izin-dropdown-tombol <?= $submenuAktif ? 'aktif' : '' ?>"
                        onclick="toggleLaporanIzin(this)"
                        aria-expanded="<?= $submenuAktif ? 'true' : 'false' ?>"
                    >
                        <i class="bi <?= $e($item['ikon']) ?>"></i>
                        <span><?= $e($item['judul']) ?></span>
                        <i class="bi bi-chevron-down izin-panah"></i>
                    </button>

                    <div class="izin-submenu">

                        <?php foreach ($item['submenu'] as $sub): ?>

                            <a
                                href="<?= $e($baseUrl) ?>/index.php?halaman=<?= $e($sub['halaman']) ?>"
                                class="izin-submenu-link <?= $halamanAktif === $sub['halaman'] ? 'aktif' : '' ?>"
                            >
                                <i class="bi <?= $e($sub['ikon']) ?>"></i>
                                <span><?= $e($sub['judul']) ?></span>
                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php else: ?>

                <?php $aktif = $halamanAktif === $item['halaman']; ?>

                <a
                    href="<?= $e($baseUrl) ?>/index.php?halaman=<?= $e($item['halaman']) ?>"
                    class="izin-menu-link <?= $aktif ? 'aktif' : '' ?>"
                    <?= $aktif ? 'aria-current="page"' : '' ?>
                >
                    <i class="bi <?= $e($item['ikon']) ?>"></i>
                    <span><?= $e($item['judul']) ?></span>
                </a>

            <?php endif; ?>

        <?php endforeach; ?>

    </nav>

    <!-- BAGIAN BAWAH SIDEBAR -->

    <div class="izin-sidebar-bawah">

        <form
            action="<?= $e($baseUrl) ?>/index.php?halaman=logout"
            method="POST"
            id="formLogoutIzin"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e(csrfToken()) ?>"
            >

            <button
                type="submit"
                class="izin-menu-keluar"
                id="tombolLogoutIzin"
            >
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>

        </form>

        <div class="izin-sidebar-footer">
            © <?= date('Y') ?> IzinLink
        </div>

    </div>

</aside>

<!-- POPUP PROSES LOGOUT -->

<div
    class="izin-logout-overlay"
    id="izinLogoutOverlay"
    aria-hidden="true"
>

    <div
        class="izin-logout-box"
        role="status"
        aria-live="polite"
    >

        <div class="izin-logout-spinner"></div>

        <h3>Sedang Keluar...</h3>

        <p>
            Mohon tunggu sebentar.<br>
            Akun kamu sedang diproses.
        </p>

        <div class="izin-logout-progress">
            <span></span>
        </div>

    </div>

</div>

<style>

/* DASAR */

.izin-sidebar,
.izin-sidebar *,
.izin-logout-overlay,
.izin-logout-overlay * {
    box-sizing: border-box;
}

/* SIDEBAR */

.izin-sidebar {
    display: flex;
    flex-direction: column;

    position: fixed !important;
    top: 0 !important;
    left: 0 !important;

    width: 255px !important;
    min-width: 255px !important;
    max-width: 255px !important;

    height: 100vh !important;
    height: 100dvh !important;

    margin: 0;
    padding: 18px 15px;

    background: #fff;
    border-right: 1px solid #f5dce8;
    box-shadow: 3px 0 15px rgba(190, 75, 125, .05);

    z-index: 1002;

    overflow: hidden;

    font-family: 'Poppins', sans-serif;
}

/* BRAND */

.izin-sidebar-brand {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 10px;

    width: 100%;
    padding: 0 3px 17px;

    border-bottom: 1px solid #f8e5ed;
}

.izin-logo {
    width: 41px;
    height: 41px;
    flex-shrink: 0;
    object-fit: contain;
}

.izin-brand-text {
    flex: 1;
    min-width: 0;
}

.izin-brand-text h2 {
    margin: 0;
    color: #c4477f;
    font-size: 20px;
    font-weight: 800;
}

.izin-brand-text p {
    margin: 3px 0 0;
    color: #92717f;
    font-size: 9px;
    line-height: 1.5;
}

/* PROFIL */

.izin-sidebar-profil {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 11px;

    width: 100%;
    padding: 13px 10px;
    margin: 13px 0;

    background: #fff0f6;
    border: 1px solid #f8dce8;
    border-radius: 13px;
}

.izin-foto-wrapper {
    position: relative;
    flex-shrink: 0;
    width: 47px;
    height: 47px;
}

.izin-foto-profil {
    width: 47px;
    height: 47px;
    object-fit: cover;
    border: 3px solid #fff;
    border-radius: 50%;
}

.izin-status-online {
    position: absolute;
    right: 1px;
    bottom: 3px;
    width: 10px;
    height: 10px;
    background: #39b978;
    border: 2px solid #fff;
    border-radius: 50%;
}

.izin-profil-info {
    flex: 1;
    min-width: 0;
}

.izin-nama-pengguna {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #49323e;
    font-size: 11px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.izin-role-pengguna {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 5px;
    padding: 3px 9px;
    color: #b73773;
    background: #fff;
    border: 1px solid #f4d3e1;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

/* AREA MENU */

.izin-sidebar-menu {
    display: flex;
    flex: 1 1 0;
    flex-direction: column;
    gap: 5px;

    width: 100%;
    min-width: 0;
    min-height: 0;

    padding-bottom: 10px;

    overflow-x: hidden;
    overflow-y: auto;

    overscroll-behavior: contain;
    scrollbar-width: thin;
    scrollbar-color: #e8b5cc transparent;
}

.izin-sidebar-menu::-webkit-scrollbar {
    width: 5px;
}

.izin-sidebar-menu::-webkit-scrollbar-thumb {
    background: #e8b5cc;
    border-radius: 10px;
}

.izin-menu-heading {
    flex-shrink: 0;
    padding: 10px 10px 8px;
    color: #a17d8d;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.izin-menu-link {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
    gap: 11px;

    width: 100%;
    min-height: 41px;
    padding: 10px 12px;

    color: #68515d;
    background: transparent;
    border: none;
    border-radius: 10px;

    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}

.izin-menu-link i:first-child {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 20px;

    width: 20px;

    color: #c66b91;
    font-size: 16px;
}

.izin-menu-link:hover {
    color: #b73773;
    background: #fff0f6;
}

.izin-menu-link.aktif {
    color: #fff;
    background: linear-gradient(135deg, #d95791, #bd3978);
    box-shadow: 0 4px 10px rgba(201, 65, 126, .16);
}

.izin-menu-link.aktif i:first-child {
    color: #fff;
}

/* DROPDOWN */

.izin-dropdown {
    flex-shrink: 0;
    width: 100%;
}

.izin-dropdown-tombol {
    cursor: pointer;
    font-family: inherit;
    text-align: left;
}

.izin-dropdown-tombol .izin-panah {
    margin-left: auto;
    transition: transform .2s ease;
}

.izin-dropdown.terbuka .izin-panah {
    transform: rotate(180deg);
}

.izin-submenu {
    display: none;
    flex-direction: column;
    gap: 4px;
    padding: 6px 0 6px 28px;
}

.izin-dropdown.terbuka .izin-submenu {
    display: flex;
}

.izin-submenu-link {
    display: flex;
    align-items: center;
    gap: 8px;

    width: 100%;
    min-height: 36px;
    padding: 8px 10px;

    color: #68515d;
    background: #fff8fb;
    border-radius: 8px;

    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
}

.izin-submenu-link:hover,
.izin-submenu-link.aktif {
    color: #b73773;
    background: #fce6ef;
}

/* BAGIAN BAWAH */

.izin-sidebar-bawah {
    display: flex;
    flex-direction: column;
    flex-shrink: 0;

    width: 100%;
    margin-top: auto;
    padding-top: 10px;

    background: #fff;
    border-top: 1px solid #f8e5ed;
}

/* FORM LOGOUT */

.izin-sidebar-bawah form {
    width: 100%;
    margin: 0;
}

.izin-menu-keluar {
    display: flex;
    align-items: center;
    gap: 11px;

    width: 100%;
    min-height: 41px;
    padding: 10px 12px;

    color: #c4477f;
    background: #fff0f6;
    border: 1px solid #f8dce8;
    border-radius: 10px;

    font-family: inherit;
    text-align: left;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
    transition: .2s ease;
}

.izin-menu-keluar:hover {
    color: #fff;
    background: #c4477f;
    border-color: #c4477f;
}

.izin-menu-keluar:disabled {
    opacity: .7;
    cursor: wait;
}

.izin-sidebar-footer {
    padding: 10px 5px 0;
    color: #a88b98;
    text-align: center;
    font-size: 9px;
}

/* POPUP PROSES LOGOUT */

.izin-logout-overlay {
    display: none;

    position: fixed;
    inset: 0;

    z-index: 999999;

    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(55, 25, 40, .48);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

.izin-logout-overlay.aktif {
    display: flex;
}

.izin-logout-box {
    width: 100%;
    max-width: 340px;

    padding: 30px 25px;

    background: #fff;
    border: 1px solid #f8dce8;
    border-radius: 20px;

    text-align: center;

    box-shadow: 0 15px 45px rgba(150, 50, 95, .2);

    animation: munculLogout .3s ease;
}

.izin-logout-spinner {
    width: 48px;
    height: 48px;

    margin: 0 auto 18px;

    border: 4px solid #f9dce9;
    border-top-color: #d95791;
    border-radius: 50%;

    animation: putarLogout .8s linear infinite;
}

.izin-logout-box h3 {
    margin: 0 0 9px;

    color: #c4477f;

    font-size: 19px;
    font-weight: 800;
}

.izin-logout-box p {
    margin: 0;

    color: #92717f;

    font-size: 12px;
    line-height: 1.7;
}

/* GARIS PROSES */

.izin-logout-progress {
    width: 100%;
    height: 5px;

    margin-top: 22px;

    overflow: hidden;

    background: #f9e5ee;
    border-radius: 20px;
}

.izin-logout-progress span {
    display: block;

    width: 40%;
    height: 100%;

    background: linear-gradient(90deg, #e98ab3, #c4477f);
    border-radius: 20px;

    animation: prosesLogout 1.2s ease-in-out infinite;
}

/* ANIMASI */

@keyframes putarLogout {
    to {
        transform: rotate(360deg);
    }
}

@keyframes prosesLogout {
    0% {
        transform: translateX(-110%);
    }

    100% {
        transform: translateX(260%);
    }
}

@keyframes munculLogout {
    from {
        opacity: 0;
        transform: translateY(12px) scale(.96);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* TOMBOL HP */

.tombol-menu-hp,
.tombol-tutup-hp,
.izin-sidebar-overlay {
    display: none;
}

/* RESPONSIF */

@media (max-width: 900px) {

    .izin-sidebar {
        width: min(270px, 85vw) !important;
        min-width: 0 !important;
        max-width: 270px !important;

        transform: translateX(-110%);
        transition: transform .3s ease;
    }

    body.sidebar-izin-terbuka .izin-sidebar {
        transform: translateX(0);
    }

    .tombol-menu-hp {
        display: flex;
        align-items: center;
        justify-content: center;

        position: fixed;
        top: 14px;
        left: 14px;

        width: 43px;
        height: 43px;

        color: #fff;
        background: #c4477f;
        border: none;
        border-radius: 12px;

        font-size: 23px;
        cursor: pointer;
        z-index: 1000;

        box-shadow: 0 4px 12px rgba(196, 71, 127, .25);
    }

    .tombol-tutup-hp {
        display: flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 30px;
        width: 30px;
        height: 30px;

        margin-left: auto;

        color: #c4477f;
        background: #fff0f6;
        border: none;
        border-radius: 8px;

        cursor: pointer;
    }

    .izin-sidebar-overlay {
        display: block;
        position: fixed;
        inset: 0;

        background: rgba(48, 25, 38, .4);

        opacity: 0;
        visibility: hidden;
        pointer-events: none;

        z-index: 1001;

        transition: opacity .3s ease, visibility .3s ease;
    }

    body.sidebar-izin-terbuka .izin-sidebar-overlay {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    body.sidebar-izin-terbuka {
        overflow: hidden;
    }
}

@media (max-width: 360px) {
    .izin-sidebar {
        width: 255px !important;
        max-width: 85vw !important;
    }
}

</style>

<script>

/* BUKA SIDEBAR HP */

function bukaSidebarIzin() {
    document.body.classList.add('sidebar-izin-terbuka');
}

/* TUTUP SIDEBAR HP */

function tutupSidebarIzin() {
    document.body.classList.remove('sidebar-izin-terbuka');
}

/* DROPDOWN LAPORAN */

function toggleLaporanIzin(tombol) {
    const dropdown = tombol.closest('.izin-dropdown');

    if (!dropdown) {
        return;
    }

    const terbuka = dropdown.classList.toggle('terbuka');

    tombol.setAttribute(
        'aria-expanded',
        terbuka ? 'true' : 'false'
    );
}

/* TUTUP DENGAN ESCAPE */

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupSidebarIzin();
    }
});

/*
|--------------------------------------------------------------------------
| POSISI GULIR MENU
|--------------------------------------------------------------------------
| Menyimpan posisi menu ketika berpindah halaman.
| Posisi dropdown laporan juga dipertahankan.
*/

(function () {

    const KUNCI_POSISI = 'izinlink_menu_sidebar_scroll';

    function pulihkanPosisiMenu() {

        const menu = document.querySelector('.izin-sidebar-menu');

        if (!menu) {
            return;
        }

        const posisi = sessionStorage.getItem(KUNCI_POSISI);

        if (posisi !== null) {
            menu.scrollTop = Number(posisi) || 0;
        }

        menu.addEventListener('scroll', function () {
            sessionStorage.setItem(
                KUNCI_POSISI,
                String(menu.scrollTop)
            );
        }, { passive: true });

        window.addEventListener('pagehide', function () {
            sessionStorage.setItem(
                KUNCI_POSISI,
                String(menu.scrollTop)
            );
        });

    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            pulihkanPosisiMenu
        );
    } else {
        pulihkanPosisiMenu();
    }

})();

/*
|--------------------------------------------------------------------------
| PROSES LOGOUT
|--------------------------------------------------------------------------
| Menampilkan popup loading sebelum formulir dikirim ke server.
*/

(function () {

    const form = document.getElementById('formLogoutIzin');
    const tombol = document.getElementById('tombolLogoutIzin');
    const overlay = document.getElementById('izinLogoutOverlay');

    if (!form || !tombol || !overlay) {
        return;
    }

    form.addEventListener('submit', function (event) {

        if (tombol.disabled) {
            event.preventDefault();
            return;
        }

        event.preventDefault();

        // Tampilkan popup proses logout.
        overlay.classList.add('aktif');
        overlay.setAttribute('aria-hidden', 'false');

        // Nonaktifkan tombol agar tidak diklik berulang kali.
        tombol.disabled = true;

        // Kirim formulir setelah animasi mulai terlihat.
        window.setTimeout(function () {
            HTMLFormElement.prototype.submit.call(form);
        }, 1000);

    });

})();

</script>
