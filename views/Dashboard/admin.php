
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$daftarUser = $daftarUser ?? [];
$daftarPengajuan = $daftarPengajuan ?? [];

$totalPengguna = (int) ($totalUser ?? $totalPengguna ?? count($daftarUser));
$totalSiswa = (int) ($totalSiswa ?? 0);
$totalKelas = (int) ($totalKelas ?? 0);
$totalPengajuan = (int) ($totalPengajuan ?? count($daftarPengajuan));

$totalMenunggu = (int) ($totalMenunggu ?? 0);
$totalDisetujui = (int) ($totalDisetujui ?? 0);
$totalDitolak = (int) ($totalDitolak ?? 0);

$namaAdmin = trim((string) (
    $_SESSION['namauser']
    ?? $_SESSION['nama_lengkap']
    ?? $_SESSION['nama']
    ?? 'Admin'
));

if ($namaAdmin === '') {
    $namaAdmin = 'Admin';
}

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$linkPengguna = $baseUrl . '/index.php?halaman=user';
$linkSiswa = $baseUrl . '/index.php?halaman=siswa';
$linkKelas = $baseUrl . '/index.php?halaman=kelas';
$linkPengajuan = $baseUrl . '/index.php?halaman=pengajuan';

$formatStatus = static function ($status): array {
    $status = strtolower(trim((string) $status));

    if ($status === 'disetujui') {
        return [
            'label' => 'Disetujui',
            'class' => 'status-disetujui'
        ];
    }

    if ($status === 'ditolak') {
        return [
            'label' => 'Ditolak',
            'class' => 'status-ditolak'
        ];
    }

    return [
        'label' => 'Menunggu',
        'class' => 'status-menunggu'
    ];
};

$daftarUserTerbaru = array_slice($daftarUser, 0, 5);
$daftarPengajuanTerbaru = array_slice($daftarPengajuan, 0, 5);

?>

<style>
.admin-dashboard-content {
    --admin-pink: #c4477f;
    --admin-pink-dark: #a92f68;
    --admin-pink-soft: #fce4ef;
    --admin-pink-light: #fff8fb;
    --admin-white: #ffffff;
    --admin-text: #49333f;
    --admin-muted: #806b78;
    --admin-border: #f0dce6;
    --admin-shadow: 0 5px 22px rgba(160, 65, 112, 0.07);

    width: 100%;
    max-width: 100%;
    min-width: 0;
    color: var(--admin-text);
    font-family: 'Poppins', sans-serif;
}

.admin-dashboard-content *,
.admin-dashboard-content *::before,
.admin-dashboard-content *::after {
    box-sizing: border-box;
}

.admin-dashboard-content a {
    text-decoration: none;
}

/* SAMBUTAN */

.admin-dashboard-content .welcome-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
    min-width: 0;
    overflow: hidden;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 17px;
    background: linear-gradient(120deg, #bd477b, #d96b9b);
    color: #ffffff;
}

.admin-dashboard-content .welcome-brand {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 17px;
}

.admin-dashboard-content .welcome-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 62px;
    height: 62px;
    padding: 5px;
    flex-shrink: 0;
    background: #ffffff;
    border-radius: 15px;
}

.admin-dashboard-content .logo-izinlink {
    display: block;
    width: 45px;
    height: 45px;
}

.admin-dashboard-content .welcome-brand-title {
    font-size: 19px;
    font-weight: 800;
}

.admin-dashboard-content .welcome-brand-subtitle {
    margin-top: 4px;
    font-size: 9px;
    color: #fff1f7;
}

.admin-dashboard-content .welcome-card h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.admin-dashboard-content .welcome-card p {
    max-width: 600px;
    margin: 8px 0 0;
    font-size: 11px;
    line-height: 1.8;
    color: #fff5fa;
}

.admin-dashboard-content .welcome-decoration {
    position: absolute;
    right: 35px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 100px;
    opacity: 0.13;
    pointer-events: none;
}

/* JUDUL BAGIAN */

.admin-dashboard-content .section-title {
    margin: 0 0 14px;
    font-size: 15px;
    font-weight: 700;
    color: var(--admin-text);
}

/* RINGKASAN DATA */

.admin-dashboard-content .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.admin-dashboard-content .stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 18px;
    background: var(--admin-white);
    border: 1px solid var(--admin-border);
    border-radius: 14px;
    box-shadow: var(--admin-shadow);
    transition: 0.2s;
}

.admin-dashboard-content .stat-card:hover {
    transform: translateY(-3px);
}

.admin-dashboard-content .stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 12px;
    background: var(--admin-pink-soft);
    color: var(--admin-pink-dark);
    font-size: 20px;
}

.admin-dashboard-content .stat-number {
    font-size: 21px;
    font-weight: 700;
    line-height: 1.3;
}

.admin-dashboard-content .stat-label {
    margin-top: 4px;
    font-size: 10px;
    color: var(--admin-muted);
}

/* STATUS PENGAJUAN */

.admin-dashboard-content .status-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.admin-dashboard-content .status-card {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 16px;
    background: var(--admin-white);
    border: 1px solid var(--admin-border);
    border-radius: 13px;
}

.admin-dashboard-content .status-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 11px;
    background: var(--admin-pink-soft);
    color: var(--admin-pink-dark);
    font-size: 18px;
}

.admin-dashboard-content .status-card-number {
    font-size: 19px;
    font-weight: 700;
}

.admin-dashboard-content .status-card-label {
    margin-top: 3px;
    font-size: 10px;
    color: var(--admin-muted);
}

/* MENU CEPAT */

.admin-dashboard-content .shortcut-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 25px;
}

.admin-dashboard-content .shortcut-card {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 16px;
    background: var(--admin-white);
    border: 1px solid var(--admin-border);
    border-radius: 13px;
    color: var(--admin-text);
    transition: 0.2s;
}

.admin-dashboard-content .shortcut-card:hover {
    border-color: #d98caf;
    transform: translateY(-2px);
    box-shadow: var(--admin-shadow);
}

.admin-dashboard-content .shortcut-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 11px;
    background: var(--admin-pink-soft);
    color: var(--admin-pink-dark);
    font-size: 18px;
}

.admin-dashboard-content .shortcut-card strong {
    display: block;
    font-size: 11px;
}

.admin-dashboard-content .shortcut-card span {
    display: block;
    margin-top: 4px;
    font-size: 9px;
    color: var(--admin-muted);
}

/* TABEL */

.admin-dashboard-content .table-card {
    width: 100%;
    min-width: 0;
    padding: 20px;
    margin-bottom: 22px;
    background: var(--admin-white);
    border: 1px solid var(--admin-border);
    border-radius: 15px;
    box-shadow: var(--admin-shadow);
}

.admin-dashboard-content .table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
}

.admin-dashboard-content .table-header h3 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
}

.admin-dashboard-content .lihat-semua {
    color: var(--admin-pink-dark);
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-dashboard-content .table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.admin-dashboard-content .table-admin {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.admin-dashboard-content .table-admin th {
    padding: 12px;
    background: #fff1f7;
    color: #80536a;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-dashboard-content .table-admin td {
    padding: 13px 12px;
    border-bottom: 1px solid #f2e4eb;
    color: #65515e;
    font-size: 10px;
    vertical-align: middle;
}

.admin-dashboard-content .table-admin tr:last-child td {
    border-bottom: none;
}

.admin-dashboard-content .empty-data {
    padding: 30px 15px !important;
    text-align: center;
    color: var(--admin-muted) !important;
}

/* ROLE */

.admin-dashboard-content .role-label {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 65px;
    padding: 6px 10px;
    border-radius: 20px;
    background: #fce4ef;
    color: #a63f6b;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

/* TOMBOL LIHAT */

.admin-dashboard-content .btn-lihat {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: 8px;
    background: #fce4ef;
    color: #a92f68;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-dashboard-content .btn-lihat:hover {
    background: #f7d2e2;
    color: #922454;
}

/* STATUS */

.admin-dashboard-content .status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-dashboard-content .status-menunggu {
    background: #fff3d9;
    color: #98620d;
}

.admin-dashboard-content .status-disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.admin-dashboard-content .status-ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

/* LAPTOP */

@media (max-width: 1200px) {
    .admin-dashboard-content .stats-grid,
    .admin-dashboard-content .shortcut-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* TABLET DAN HP */

@media (max-width: 768px) {
    .admin-dashboard-content .welcome-card {
        padding: 18px;
        margin-bottom: 20px;
    }

    .admin-dashboard-content .welcome-logo {
        width: 52px;
        height: 52px;
    }

    .admin-dashboard-content .welcome-brand-title {
        font-size: 17px;
    }

    .admin-dashboard-content .welcome-card h2 {
        font-size: 16px;
    }

    .admin-dashboard-content .welcome-card p {
        max-width: 90%;
        font-size: 10px;
    }

    .admin-dashboard-content .welcome-decoration {
        right: 10px;
        font-size: 45px;
    }

    .admin-dashboard-content .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 20px;
    }

    .admin-dashboard-content .stat-card {
        padding: 12px 9px;
        gap: 8px;
    }

    .admin-dashboard-content .stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .admin-dashboard-content .stat-number {
        font-size: 17px;
    }

    .admin-dashboard-content .stat-label {
        font-size: 9px;
    }

    .admin-dashboard-content .status-grid {
        gap: 7px;
        margin-bottom: 20px;
    }

    .admin-dashboard-content .status-card {
        padding: 10px 7px;
        gap: 6px;
    }

    .admin-dashboard-content .status-card-icon {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }

    .admin-dashboard-content .status-card-number {
        font-size: 15px;
    }

    .admin-dashboard-content .status-card-label {
        font-size: 8px;
    }

    .admin-dashboard-content .shortcut-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 20px;
    }

    .admin-dashboard-content .shortcut-card {
        padding: 12px 9px;
    }

    .admin-dashboard-content .shortcut-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .admin-dashboard-content .shortcut-card strong {
        font-size: 10px;
    }

    .admin-dashboard-content .shortcut-card span {
        font-size: 8px;
    }

    .admin-dashboard-content .table-card {
        padding: 13px;
    }

    .admin-dashboard-content .table-header h3 {
        font-size: 12px;
    }

    .admin-dashboard-content .lihat-semua {
        font-size: 9px;
    }
}

/* HP KECIL */

@media (max-width: 420px) {
    .admin-dashboard-content .welcome-card {
        padding: 15px;
    }

    .admin-dashboard-content .welcome-brand {
        gap: 9px;
    }

    .admin-dashboard-content .welcome-brand-title {
        font-size: 16px;
    }

    .admin-dashboard-content .welcome-brand-subtitle {
        font-size: 8px;
    }

    .admin-dashboard-content .welcome-card h2 {
        font-size: 14px;
    }

    .admin-dashboard-content .welcome-card p {
        font-size: 9px;
    }

    .admin-dashboard-content .stats-grid {
        gap: 7px;
    }

    .admin-dashboard-content .stat-card {
        padding: 10px 7px;
    }

    .admin-dashboard-content .stat-icon {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }

    .admin-dashboard-content .stat-number {
        font-size: 15px;
    }

    .admin-dashboard-content .stat-label {
        font-size: 8px;
    }

    .admin-dashboard-content .status-grid {
        grid-template-columns: 1fr;
    }

    .admin-dashboard-content .status-card {
        padding: 11px;
    }

    .admin-dashboard-content .status-card-label {
        font-size: 9px;
    }

    .admin-dashboard-content .shortcut-grid {
        grid-template-columns: 1fr;
    }

    .admin-dashboard-content .table-card {
        padding: 11px;
    }
}
</style>

<div class="admin-dashboard-content">

    <!-- SAMBUTAN -->

    <section class="welcome-card">
        <div>

            <div class="welcome-brand">

                <div class="welcome-logo">
                    <svg
                        class="logo-izinlink"
                        viewBox="0 0 100 100"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-label="Logo IzinLink"
                    >
                        <rect x="5" y="5" width="90" height="90" rx="25" fill="#fff0f6"/>

                        <path
                            d="M50 17 L76 27 V48 C76 66 65 78 50 85 C35 78 24 66 24 48 V27 Z"
                            fill="#c4477f"
                        />

                        <path
                            d="M38 49 L46 57 L64 39"
                            fill="none"
                            stroke="white"
                            stroke-width="7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div>
                    <div class="welcome-brand-title">IzinLink</div>
                    <div class="welcome-brand-subtitle">
                        Sistem Informasi Izin Keluar Kelas
                    </div>
                </div>

            </div>

            <h2>Selamat Datang, <?= $e($namaAdmin); ?>!</h2>

            <p>
                Kelola data pengguna, siswa, kelas, dan pengajuan izin
                melalui dashboard admin IzinLink.
            </p>

        </div>

        <i class="bi bi-stars welcome-decoration"></i>
    </section>

    <!-- RINGKASAN DATA -->

    <section>
        <h3 class="section-title">Ringkasan Data</h3>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $e($totalPengguna); ?></div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $e($totalSiswa); ?></div>
                    <div class="stat-label">Total Siswa</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-door-open"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $e($totalKelas); ?></div>
                    <div class="stat-label">Total Kelas</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $e($totalPengajuan); ?></div>
                    <div class="stat-label">Total Pengajuan</div>
                </div>
            </div>

        </div>
    </section>

    <!-- STATUS PENGAJUAN -->

    <section>
        <h3 class="section-title">Status Pengajuan Izin</h3>

        <div class="status-grid">

            <div class="status-card">
                <div class="status-card-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="status-card-number"><?= $e($totalMenunggu); ?></div>
                    <div class="status-card-label">Menunggu</div>
                </div>
            </div>

            <div class="status-card">
                <div class="status-card-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="status-card-number"><?= $e($totalDisetujui); ?></div>
                    <div class="status-card-label">Disetujui</div>
                </div>
            </div>

            <div class="status-card">
                <div class="status-card-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="status-card-number"><?= $e($totalDitolak); ?></div>
                    <div class="status-card-label">Ditolak</div>
                </div>
            </div>

        </div>
    </section>

    <!-- MENU CEPAT -->

    <section>
        <h3 class="section-title">Menu Cepat</h3>

        <div class="shortcut-grid">

            <a href="<?= $e($linkPengguna); ?>" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <strong>Data Pengguna</strong>
                    <span>Kelola akun pengguna.</span>
                </div>
            </a>

            <a href="<?= $e($linkSiswa); ?>" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <strong>Data Siswa</strong>
                    <span>Kelola data siswa.</span>
                </div>
            </a>

            <a href="<?= $e($linkKelas); ?>" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="bi bi-door-open"></i>
                </div>
                <div>
                    <strong>Data Kelas</strong>
                    <span>Kelola data kelas.</span>
                </div>
            </a>

            <a href="<?= $e($linkPengajuan); ?>" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="bi bi-file-earmark-check"></i>
                </div>
                <div>
                    <strong>Data Pengajuan</strong>
                    <span>Kelola pengajuan izin.</span>
                </div>
            </a>

        </div>
    </section>

    <!-- DATA PENGGUNA TERBARU -->

    <section class="table-card">

        <div class="table-header">
            <h3>
                <i class="bi bi-people-fill" style="color:#c4477f;"></i>
                Data Pengguna Terbaru
            </h3>

            <a href="<?= $e($linkPengguna); ?>" class="lihat-semua">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-admin">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarUserTerbaru)): ?>

                        <?php foreach ($daftarUserTerbaru as $index => $user): ?>

                            <?php
                            $iduser = (int) ($user['iduser'] ?? 0);
                            $nama = $user['nama'] ?? '-';
                            $username = $user['username'] ?? '-';
                            $role = ucfirst(strtolower(trim((string) ($user['role'] ?? '-'))));
                            ?>

                            <tr>
                                <td><?= $e($index + 1); ?></td>

                                <td>
                                    <strong><?= $e($nama); ?></strong>
                                </td>

                                <td><?= $e($username); ?></td>

                                <td>
                                    <span class="role-label">
                                        <?= $e($role); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($iduser > 0): ?>
                                        <a
                                            href="<?= $e($baseUrl . '/index.php?halaman=lihatuser&id=' . $iduser); ?>"
                                            class="btn-lihat"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Lihat
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-data">
                                <i class="bi bi-person-x" style="font-size:25px;"></i>
                                <br>
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </section>

    <!-- PENGAJUAN TERBARU -->

    <section class="table-card">

        <div class="table-header">
            <h3>
                <i class="bi bi-file-earmark-text" style="color:#c4477f;"></i>
                Pengajuan Terbaru
            </h3>

            <a href="<?= $e($linkPengajuan); ?>" class="lihat-semua">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-admin">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Tujuan</th>
                        <th>Alasan</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarPengajuanTerbaru)): ?>

                        <?php foreach ($daftarPengajuanTerbaru as $index => $pengajuan): ?>

                            <?php
                            $status = $formatStatus(
                                $pengajuan['status'] ?? 'Menunggu'
                            );

                            $waktuKeluar = $pengajuan['waktukeluar']
                                ?? $pengajuan['tanggal']
                                ?? '-';

                            if (
                                $waktuKeluar !== '-'
                                && strtotime((string) $waktuKeluar) !== false
                            ) {
                                $waktuKeluar = date(
                                    'd-m-Y H:i',
                                    strtotime((string) $waktuKeluar)
                                );
                            }

                            $namaSiswa = $pengajuan['namasiswa']
                                ?? $pengajuan['nama_siswa']
                                ?? $pengajuan['nama']
                                ?? '-';
                            ?>

                            <tr>
                                <td><?= $e($index + 1); ?></td>
                                <td><?= $e($namaSiswa); ?></td>
                                <td><?= $e($pengajuan['tujuan'] ?? '-'); ?></td>
                                <td><?= $e($pengajuan['alasan'] ?? '-'); ?></td>
                                <td><?= $e($waktuKeluar); ?></td>

                                <td>
                                    <span class="status <?= $e($status['class']); ?>">
                                        <?= $e($status['label']); ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-data">
                                <i class="bi bi-inbox" style="font-size:25px;"></i>
                                <br>
                                Belum ada pengajuan izin.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </section>

</div>
