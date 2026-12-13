
<?php

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$halamanAktif = $_GET['halaman'] ?? 'dashboardadmin';
$role = strtolower(trim($_SESSION['role'] ?? 'admin'));

$menu = [
    'admin' => [
        ['judul' => 'Dashboard', 'halaman' => 'dashboardadmin', 'ikon' => 'bi-speedometer2'],
        ['judul' => 'Data Pengguna', 'halaman' => 'user', 'ikon' => 'bi-people'],
        ['judul' => 'Data Siswa', 'halaman' => 'siswa', 'ikon' => 'bi-person-vcard'],
        ['judul' => 'Data Kelas', 'halaman' => 'kelas', 'ikon' => 'bi-building'],
        ['judul' => 'Pengajuan Izin', 'halaman' => 'pengajuan', 'ikon' => 'bi-envelope-paper'],
        ['judul' => 'Laporan', 'halaman' => 'laporan', 'ikon' => 'bi-file-earmark-bar-graph'],
    ],
    'guru' => [
        ['judul' => 'Dashboard', 'halaman' => 'dashboardguru', 'ikon' => 'bi-speedometer2'],
        ['judul' => 'Pengajuan Izin', 'halaman' => 'pengajuan', 'ikon' => 'bi-envelope-paper'],
        ['judul' => 'Laporan', 'halaman' => 'laporan', 'ikon' => 'bi-file-earmark-bar-graph'],
    ],
    'siswa' => [
        ['judul' => 'Dashboard', 'halaman' => 'dashboardsiswa', 'ikon' => 'bi-speedometer2'],
        ['judul' => 'Profil Saya', 'halaman' => 'profilsiswa', 'ikon' => 'bi-person-circle'],
        ['judul' => 'Ajukan Izin', 'halaman' => 'pengajuanizin', 'ikon' => 'bi-pencil-square'],
        ['judul' => 'Riwayat Izin', 'halaman' => 'riwayatpengajuan', 'ikon' => 'bi-clock-history'],
    ],
];

$menuAktif = $menu[$role] ?? $menu['siswa'];

$nama = $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? $_SESSION['nama_lengkap']
    ?? 'Pengguna';

$foto = $_SESSION['foto'] ?? '';

$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$urlFoto = $foto
    ? $baseUrl . '/' . ltrim($foto, '/')
    : $baseUrl . '/assets/images/user/default.png';

?>

<style>
.izin-mobile-header {
    display: none;
}

.izin-sidebar-overlay {
    display: none;
}

.izin-sidebar {
    width: 255px;
    min-width: 255px;
    flex: 0 0 255px;
    min-height: 100vh;
    height: 100vh;
    position: sticky;
    top: 0;
    background: #ffffff;
    border-right: 1px solid #f4dce7;
    padding: 22px 15px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    overflow-y: auto;
    box-sizing: border-box;
}

/* LOGO SIDEBAR */

.izin-sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 12px 28px;
}

.izin-logo-icon {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fce7f0;
    border-radius: 14px;
    color: #c65380;
    font-size: 29px;
}

.izin-sidebar-brand-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.izin-sidebar-brand-text strong {
    color: #c65380;
    font-size: 25px;
    font-weight: 900;
    letter-spacing: -0.7px;
    line-height: 1.2;
}

.izin-sidebar-brand-text small {
    color: #888;
    font-size: 10px;
    font-weight: 600;
}

/* PROFIL */

.izin-sidebar-profile {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 11px;
    margin-bottom: 22px;
    background: #fff5f9;
    border: 1px solid #f8e1eb;
    border-radius: 13px;
}

.izin-sidebar-profile img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #f0b6ce;
}

.izin-sidebar-profile-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.izin-sidebar-profile-info strong {
    color: #4d3440;
    font-size: 12px;
    font-weight: 800;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.izin-sidebar-profile-info small {
    color: #c65380;
    font-size: 10px;
    font-weight: 700;
    text-transform: capitalize;
}

/* MENU */

.izin-sidebar-label {
    color: #b18b9d;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    padding: 0 12px;
    margin-bottom: 10px;
}

.izin-sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.izin-sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 13px;
    color: #75616b;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    border-radius: 10px;
    transition: 0.2s ease;
}

.izin-sidebar-menu a i {
    font-size: 17px;
}

.izin-sidebar-menu a:hover {
    background: #fff2f7;
    color: #c65380;
}

.izin-sidebar-menu a.active {
    background: #fce7f0;
    color: #c65380;
    font-weight: 900;
    box-shadow: inset 3px 0 #d95791;
}

/* KELUAR */

.izin-sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
}

.izin-sidebar-logout {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 13px;
    border-radius: 10px;
    text-decoration: none;
    color: #d45b79;
    font-size: 13px;
    font-weight: 800;
}

.izin-sidebar-logout:hover {
    background: #fff0f3;
    color: #bd3e61;
}

/* TAMPILAN HP */

@media (max-width: 768px) {
    .izin-mobile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #fff;
        border-bottom: 1px solid #f4dce7;
        position: sticky;
        top: 0;
        z-index: 1001;
    }

    .izin-mobile-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #c65380;
        font-size: 21px;
        font-weight: 900;
    }

    .izin-mobile-brand .izin-logo-icon {
        width: 36px;
        height: 36px;
        font-size: 22px;
        border-radius: 10px;
    }

    .izin-mobile-toggle {
        border: 0;
        background: #fce7f0;
        color: #c65380;
        border-radius: 9px;
        padding: 8px 11px;
        font-size: 20px;
    }

    .izin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 275px;
        max-width: 85vw;
        height: 100vh;
        min-height: 100vh;
        transform: translateX(-105%);
        transition: transform 0.25s ease;
        z-index: 1100;
    }

    .izin-sidebar.open {
        transform: translateX(0);
    }

    .izin-sidebar-overlay.show {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(40, 20, 30, 0.35);
        z-index: 1090;
    }
}
</style>

<!-- HEADER MOBILE -->
<div class="izin-mobile-header">
    <div class="izin-mobile-brand">
        <div class="izin-logo-icon">
            <i class="bi bi-journal-check"></i>
        </div>
        <span>IzinLink</span>
    </div>

    <button type="button" class="izin-mobile-toggle" id="izinMenuToggle">
        <i class="bi bi-list"></i>
    </button>
</div>

<div class="izin-sidebar-overlay" id="izinSidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="izin-sidebar" id="izinSidebar">

    <!-- LOGO DAN NAMA APLIKASI -->
    <div class="izin-sidebar-brand">
        <div class="izin-logo-icon">
            <i class="bi bi-journal-check"></i>
        </div>

        <div class="izin-sidebar-brand-text">
            <strong>IzinLink</strong>
            <small>SMKN 1 Karang Baru</small>
        </div>
    </div>

    <!-- PROFIL PENGGUNA -->
    <div class="izin-sidebar-profile">
        <img
            src="<?= $e($urlFoto); ?>"
            alt="Foto Profil"
            onerror="this.src='<?= $e($baseUrl . '/assets/images/user/default.png'); ?>'"
        >

        <div class="izin-sidebar-profile-info">
            <strong><?= $e($nama); ?></strong>
            <small><?= $e($role); ?></small>
        </div>
    </div>

    <!-- MENU -->
    <div class="izin-sidebar-label">MENU UTAMA</div>

    <nav class="izin-sidebar-menu">
        <?php foreach ($menuAktif as $item): ?>
            <a
                href="<?= $e($baseUrl . '/index.php?halaman=' . $item['halaman']); ?>"
                class="<?= $halamanAktif === $item['halaman'] ? 'active' : ''; ?>"
            >
                <i class="bi <?= $e($item['ikon']); ?>"></i>
                <span><?= $e($item['judul']); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- KELUAR -->
    <div class="izin-sidebar-bottom">
        <a
            href="<?= $e($baseUrl . '/index.php?halaman=logout'); ?>"
            class="izin-sidebar-logout"
            onclick="return confirm('Apakah kamu yakin ingin keluar?')"
        >
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </a>
    </div>

</aside>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('izinMenuToggle');
    const sidebar = document.getElementById('izinSidebar');
    const overlay = document.getElementById('izinSidebarOverlay');

    if (!toggle || !sidebar || !overlay) return;

    function bukaMenu() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    }

    function tutupMenu() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            tutupMenu();
        } else {
            bukaMenu();
        }
    });

    overlay.addEventListener('click', tutupMenu);
});
</script>
