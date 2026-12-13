
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| DATA DASHBOARD SISWA
|--------------------------------------------------------------------------
| Satu file ini digunakan oleh semua akun siswa.
| Data tetap mengikuti hasil dari controller siswa yang sedang login.
*/

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
$basePath = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);

$daftarPengajuan = $daftarPengajuan ?? [];

$totalPengajuan = (int) ($totalPengajuan ?? 0);
$totalMenunggu = (int) ($totalMenunggu ?? 0);
$totalDisetujui = (int) ($totalDisetujui ?? 0);
$totalDitolak = (int) ($totalDitolak ?? 0);

$namaSiswa = trim((string) (
    $_SESSION['namasiswa']
    ?? $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? 'Siswa'
));

if ($namaSiswa === '') {
    $namaSiswa = 'Siswa';
}

$inisialSiswa = strtoupper(substr($namaSiswa, 0, 1));

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

/*
|--------------------------------------------------------------------------
| FOTO SISWA
|--------------------------------------------------------------------------
*/

$urlFotoSiswa = '';
$fotoSession = trim((string) ($_SESSION['foto'] ?? ''));

if ($fotoSession !== '') {

    $fotoSession = str_replace('\\', '/', $fotoSession);
    $fotoSession = ltrim($fotoSession, '/');

    $daftarKemungkinanFoto = [];

    if (strpos($fotoSession, 'assets/') === 0) {
        $daftarKemungkinanFoto[] = $fotoSession;
    } elseif (strpos($fotoSession, '/') !== false) {
        $daftarKemungkinanFoto[] = $fotoSession;
    } else {
        $daftarKemungkinanFoto[] = 'assets/image/siswa/' . $fotoSession;
        $daftarKemungkinanFoto[] = 'assets/images/siswa/' . $fotoSession;
        $daftarKemungkinanFoto[] = 'assets/images/user/' . $fotoSession;
    }

    foreach ($daftarKemungkinanFoto as $lokasiFoto) {
        if (is_file($basePath . '/' . $lokasiFoto)) {
            $urlFotoSiswa = $baseUrl . '/' . $lokasiFoto;
            break;
        }
    }
}

/*
|--------------------------------------------------------------------------
| LINK MENU
|--------------------------------------------------------------------------
*/

$linkPengajuan = $baseUrl . '/index.php?halaman=tambahpengajuan';
$linkRiwayat = $baseUrl . '/index.php?halaman=riwayatpengajuan';
$linkProfil = $baseUrl . '/index.php?halaman=profilsiswa';

/*
|--------------------------------------------------------------------------
| STATUS PENGAJUAN
|--------------------------------------------------------------------------
*/

$formatStatus = static function ($status) {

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

?>

<style>
.dashboard-siswa,
.dashboard-siswa * {
    box-sizing: border-box;
}

.dashboard-siswa {
    width: 100%;
    min-width: 0;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.dashboard-siswa a {
    text-decoration: none;
}

/* JUDUL HALAMAN */

.dashboard-siswa-heading {
    margin-bottom: 22px;
}

.dashboard-siswa-heading h2 {
    margin: 0;
    color: #c65380;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.4;
}

.dashboard-siswa-heading p {
    margin: 5px 0 0;
    color: #806b78;
    font-size: 12px;
    line-height: 1.7;
}

/* KARTU PROFIL */

.dashboard-siswa-profile {
    display: flex;
    align-items: center;
    gap: 18px;
    width: 100%;
    padding: 20px;
    margin-bottom: 22px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .06);
}

.dashboard-siswa-photo {
    display: block;
    width: 68px;
    height: 68px;
    flex: 0 0 68px;
    object-fit: cover;
    border: 3px solid #fce4ef;
    border-radius: 50%;
}

.dashboard-siswa-photo-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 68px;
    height: 68px;
    flex: 0 0 68px;
    color: #a92f68;
    background: #fce4ef;
    border: 3px solid #f2c5da;
    border-radius: 50%;
    font-size: 25px;
    font-weight: 800;
}

.dashboard-siswa-profile-info {
    min-width: 0;
}

.dashboard-siswa-profile-info h3 {
    margin: 0;
    color: #49333f;
    font-size: 16px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.dashboard-siswa-profile-info p {
    margin: 5px 0 0;
    color: #806b78;
    font-size: 11px;
}

.dashboard-siswa-profile-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 10px;
    color: #a92f68;
    font-size: 11px;
    font-weight: 700;
}

/* SAMBUTAN */

.dashboard-siswa-welcome {
    position: relative;
    overflow: hidden;
    padding: 25px;
    margin-bottom: 24px;
    border-radius: 16px;
    background: linear-gradient(120deg, #bd477b, #d96b9b);
    color: #fff;
}

.dashboard-siswa-welcome h2 {
    position: relative;
    z-index: 1;
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.dashboard-siswa-welcome p {
    position: relative;
    z-index: 1;
    max-width: 570px;
    margin: 8px 0 0;
    color: #fff5fa;
    font-size: 11px;
    line-height: 1.8;
}

.dashboard-siswa-decoration {
    position: absolute;
    top: 50%;
    right: 30px;
    transform: translateY(-50%);
    color: #fff;
    font-size: 70px;
    opacity: .17;
}

/* JUDUL BAGIAN */

.dashboard-siswa-section-title {
    margin: 0 0 14px;
    color: #49333f;
    font-size: 15px;
    font-weight: 700;
}

/* STATISTIK */

.dashboard-siswa-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.dashboard-siswa-stat {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 17px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 14px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .06);
}

.dashboard-siswa-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 12px;
    font-size: 20px;
}

.dashboard-siswa-stat-number {
    color: #49333f;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
}

.dashboard-siswa-stat-label {
    margin-top: 4px;
    color: #806b78;
    font-size: 10px;
}

/* MENU CEPAT */

.dashboard-siswa-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 25px;
}

.dashboard-siswa-action {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 17px;
    color: #49333f;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 13px;
    transition: .2s;
}

.dashboard-siswa-action:hover {
    color: #49333f;
    border-color: #d98caf;
    transform: translateY(-2px);
    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
}

.dashboard-siswa-action-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 11px;
    font-size: 19px;
}

.dashboard-siswa-action strong {
    display: block;
    font-size: 12px;
}

.dashboard-siswa-action span {
    display: block;
    margin-top: 4px;
    color: #806b78;
    font-size: 10px;
}

/* TABEL */

.dashboard-siswa-table-card {
    width: 100%;
    min-width: 0;
    padding: 20px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 15px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .06);
}

.dashboard-siswa-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
}

.dashboard-siswa-table-header h3 {
    margin: 0;
    color: #49333f;
    font-size: 14px;
    font-weight: 700;
}

.dashboard-siswa-see-all {
    color: #a92f68;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dashboard-siswa-table-responsive {
    width: 100%;
    overflow-x: auto;
}

.dashboard-siswa-table {
    width: 100%;
    min-width: 550px;
    border-collapse: collapse;
}

.dashboard-siswa-table th {
    padding: 12px 13px;
    color: #80536a;
    background: #fff1f7;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
}

.dashboard-siswa-table td {
    padding: 13px;
    color: #65515e;
    border-bottom: 1px solid #f2e4eb;
    font-size: 10px;
    vertical-align: middle;
}

.dashboard-siswa-table tr:last-child td {
    border-bottom: none;
}

/* STATUS */

.dashboard-siswa-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.status-menunggu {
    color: #98620d;
    background: #fff3d9;
}

.status-disetujui {
    color: #267a49;
    background: #e5f8ed;
}

.status-ditolak {
    color: #b83d58;
    background: #ffe9ed;
}

.dashboard-siswa-empty {
    padding: 30px 15px !important;
    color: #806b78 !important;
    text-align: center;
}

/* FOOTER */

.dashboard-siswa-footer {
    padding: 22px 5px 5px;
    color: #806b78;
    font-size: 10px;
    text-align: center;
}

/* RESPONSIVE LAPTOP */

@media (max-width: 1100px) {
    .dashboard-siswa-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* RESPONSIVE TABLET DAN HP */

@media (max-width: 600px) {
    .dashboard-siswa-heading h2 {
        font-size: 20px;
    }

    .dashboard-siswa-heading p {
        font-size: 11px;
    }

    .dashboard-siswa-profile {
        padding: 15px;
        gap: 12px;
    }

    .dashboard-siswa-photo,
    .dashboard-siswa-photo-fallback {
        width: 55px;
        height: 55px;
        flex-basis: 55px;
    }

    .dashboard-siswa-profile-info h3 {
        font-size: 13px;
    }

    .dashboard-siswa-welcome {
        padding: 21px;
    }

    .dashboard-siswa-welcome h2 {
        font-size: 17px;
    }

    .dashboard-siswa-welcome p {
        max-width: 85%;
        font-size: 10px;
    }

    .dashboard-siswa-decoration {
        right: 13px;
        font-size: 45px;
    }

    .dashboard-siswa-stats {
        gap: 9px;
    }

    .dashboard-siswa-stat {
        gap: 9px;
        padding: 12px 9px;
    }

    .dashboard-siswa-stat-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 16px;
    }

    .dashboard-siswa-stat-number {
        font-size: 17px;
    }

    .dashboard-siswa-stat-label {
        font-size: 9px;
    }

    .dashboard-siswa-actions {
        grid-template-columns: 1fr;
    }

    .dashboard-siswa-table-card {
        padding: 15px;
    }
}

@media (max-width: 360px) {
    .dashboard-siswa-stats {
        grid-template-columns: 1fr;
    }

    .dashboard-siswa-table-header {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<!-- KONTEN DASHBOARD SISWA -->

<div class="dashboard-siswa">

    <!-- JUDUL -->

    <div class="dashboard-siswa-heading">
        <h2>Dashboard Siswa</h2>
        <p>Ringkasan informasi dan aktivitas pengajuan izin kamu.</p>
    </div>

    <!-- PROFIL -->

    <section class="dashboard-siswa-profile">

        <?php if ($urlFotoSiswa !== ''): ?>

            <img
                src="<?= $e($urlFotoSiswa); ?>"
                alt="Foto Profil <?= $e($namaSiswa); ?>"
                class="dashboard-siswa-photo"
                onerror="this.onerror=null;this.style.display='none';"
            >

        <?php else: ?>

            <div class="dashboard-siswa-photo-fallback">
                <?= $e($inisialSiswa); ?>
            </div>

        <?php endif; ?>

        <div class="dashboard-siswa-profile-info">

            <h3><?= $e($namaSiswa); ?></h3>

            <p>Selamat datang di halaman siswa IzinLink.</p>

            <a
                href="<?= $e($linkProfil); ?>"
                class="dashboard-siswa-profile-link"
            >
                <i class="bi bi-person"></i>
                Lihat Profil
            </a>

        </div>

    </section>

    <!-- SAMBUTAN -->

    <section class="dashboard-siswa-welcome">

        <h2>Selamat Datang, <?= $e($namaSiswa); ?>!</h2>

        <p>
            Gunakan IzinLink untuk mengajukan izin keluar kelas,
            melihat status persetujuan, dan memantau riwayat pengajuan izin.
        </p>

        <i class="bi bi-stars dashboard-siswa-decoration"></i>

    </section>

    <!-- STATISTIK -->

    <section>

        <h3 class="dashboard-siswa-section-title">
            Ringkasan Pengajuan Izin
        </h3>

        <div class="dashboard-siswa-stats">

            <div class="dashboard-siswa-stat">
                <div class="dashboard-siswa-stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="dashboard-siswa-stat-number">
                        <?= $e($totalPengajuan); ?>
                    </div>
                    <div class="dashboard-siswa-stat-label">
                        Total Pengajuan
                    </div>
                </div>
            </div>

            <div class="dashboard-siswa-stat">
                <div class="dashboard-siswa-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="dashboard-siswa-stat-number">
                        <?= $e($totalMenunggu); ?>
                    </div>
                    <div class="dashboard-siswa-stat-label">
                        Menunggu
                    </div>
                </div>
            </div>

            <div class="dashboard-siswa-stat">
                <div class="dashboard-siswa-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="dashboard-siswa-stat-number">
                        <?= $e($totalDisetujui); ?>
                    </div>
                    <div class="dashboard-siswa-stat-label">
                        Disetujui
                    </div>
                </div>
            </div>

            <div class="dashboard-siswa-stat">
                <div class="dashboard-siswa-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="dashboard-siswa-stat-number">
                        <?= $e($totalDitolak); ?>
                    </div>
                    <div class="dashboard-siswa-stat-label">
                        Ditolak
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- MENU CEPAT -->

    <section>

        <h3 class="dashboard-siswa-section-title">
            Menu Cepat
        </h3>

        <div class="dashboard-siswa-actions">

            <a
                href="<?= $e($linkPengajuan); ?>"
                class="dashboard-siswa-action"
            >
                <div class="dashboard-siswa-action-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <strong>Ajukan Izin</strong>
                    <span>Buat pengajuan izin keluar kelas.</span>
                </div>
            </a>

            <a
                href="<?= $e($linkRiwayat); ?>"
                class="dashboard-siswa-action"
            >
                <div class="dashboard-siswa-action-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <strong>Riwayat Pengajuan</strong>
                    <span>Lihat semua pengajuan izin kamu.</span>
                </div>
            </a>

        </div>

    </section>

    <!-- PENGAJUAN TERBARU -->

    <section class="dashboard-siswa-table-card">

        <div class="dashboard-siswa-table-header">

            <h3>Pengajuan Terbaru</h3>

            <a
                href="<?= $e($linkRiwayat); ?>"
                class="dashboard-siswa-see-all"
            >
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="dashboard-siswa-table-responsive">

            <table class="dashboard-siswa-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tujuan</th>
                        <th>Alasan</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarPengajuan)): ?>

                        <?php foreach ($daftarPengajuan as $index => $pengajuan): ?>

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

                            ?>

                            <tr>
                                <td><?= $e($index + 1); ?></td>
                                <td><?= $e($pengajuan['tujuan'] ?? '-'); ?></td>
                                <td><?= $e($pengajuan['alasan'] ?? '-'); ?></td>
                                <td><?= $e($waktuKeluar); ?></td>
                                <td>
                                    <span class="dashboard-siswa-status <?= $e($status['class']); ?>">
                                        <?= $e($status['label']); ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="dashboard-siswa-empty">
                                <i class="bi bi-inbox"></i>
                                <br>
                                Belum ada pengajuan izin.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <footer class="dashboard-siswa-footer">
        © <?= date('Y'); ?> IzinLink — Sistem Informasi Izin Keluar Kelas
    </footer>

</div>
