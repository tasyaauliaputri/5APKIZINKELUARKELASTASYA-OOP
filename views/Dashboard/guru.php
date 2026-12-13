
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$daftarPengajuan = $daftarPengajuan ?? [];

if (!is_array($daftarPengajuan)) {
    $daftarPengajuan = [];
}

$totalPengajuan = (int) ($totalPengajuan ?? count($daftarPengajuan));
$totalMenunggu = (int) ($totalMenunggu ?? 0);
$totalDisetujui = (int) ($totalDisetujui ?? 0);
$totalDitolak = (int) ($totalDitolak ?? 0);

$namaGuru = trim((string) (
    $_SESSION['namauser']
    ?? $_SESSION['nama']
    ?? 'Guru'
));

if ($namaGuru === '') {
    $namaGuru = 'Guru';
}

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$linkPengajuan = $baseUrl . '/index.php?halaman=pengajuan';
$linkLaporan = $baseUrl . '/index.php?halaman=laporanharian';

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

?>

<style>
.guru-dashboard,
.guru-dashboard * {
    box-sizing: border-box;
}

.guru-dashboard {
    width: 100%;
    max-width: 1500px;
    min-width: 0;
    margin: 0 auto;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.guru-dashboard a {
    text-decoration: none;
}

/* SAMBUTAN */

.guru-welcome {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
    min-width: 0;
    padding: 25px;
    margin-bottom: 25px;
    overflow: hidden;
    color: #fff;
    background: linear-gradient(120deg, #bd477b, #d96b9b);
    border-radius: 17px;
}

.guru-welcome-brand {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 17px;
}

.guru-welcome-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    background: #fff;
    border-radius: 14px;
}

.guru-welcome-logo i {
    color: #c4477f;
    font-size: 32px;
}

.guru-welcome-brand-title {
    font-size: 19px;
    font-weight: 800;
}

.guru-welcome-brand-subtitle {
    margin-top: 4px;
    color: #fff1f7;
    font-size: 9px;
}

.guru-welcome h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.guru-welcome p {
    max-width: 600px;
    margin: 8px 0 0;
    color: #fff5fa;
    font-size: 11px;
    line-height: 1.8;
}

.guru-welcome-decoration {
    position: absolute;
    top: 50%;
    right: 35px;
    color: #fff;
    font-size: 100px;
    opacity: .13;
    transform: translateY(-50%);
    pointer-events: none;
}

/* JUDUL */

.guru-section-title {
    margin: 0 0 14px;
    color: #49333f;
    font-size: 15px;
    font-weight: 700;
}

/* STATISTIK */

.guru-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.guru-stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 18px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 14px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
    transition: transform .2s ease;
}

.guru-stat-card:hover {
    transform: translateY(-3px);
}

.guru-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 12px;
    font-size: 20px;
}

.guru-stat-number {
    color: #49333f;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.3;
}

.guru-stat-label {
    margin-top: 4px;
    color: #806b78;
    font-size: 10px;
}

/* STATUS */

.guru-status-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.guru-status-card {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 16px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 13px;
}

.guru-status-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 11px;
    font-size: 18px;
}

.guru-status-number {
    font-size: 19px;
    font-weight: 700;
}

.guru-status-label {
    margin-top: 3px;
    color: #806b78;
    font-size: 10px;
}

/* MENU CEPAT */

.guru-shortcut-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.guru-shortcut-card {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 18px;
    color: #49333f;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 13px;
    transition: .2s ease;
}

.guru-shortcut-card:hover {
    color: #49333f;
    border-color: #d98caf;
    transform: translateY(-2px);
    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
}

.guru-shortcut-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 11px;
    font-size: 19px;
}

.guru-shortcut-card strong {
    display: block;
    font-size: 11px;
}

.guru-shortcut-card span {
    display: block;
    margin-top: 4px;
    color: #806b78;
    font-size: 9px;
}

/* TABEL */

.guru-table-card {
    width: 100%;
    min-width: 0;
    padding: 20px;
    margin-bottom: 10px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 15px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
}

.guru-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
}

.guru-table-header h3 {
    margin: 0;
    color: #49333f;
    font-size: 14px;
    font-weight: 700;
}

.guru-table-header h3 i {
    color: #c4477f;
}

.guru-lihat-semua {
    color: #a92f68;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.guru-table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.guru-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.guru-table th {
    padding: 12px;
    color: #80536a;
    background: #fff1f7;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.guru-table td {
    padding: 13px 12px;
    color: #65515e;
    border-bottom: 1px solid #f2e4eb;
    font-size: 10px;
    vertical-align: middle;
}

.guru-table tr:last-child td {
    border-bottom: none;
}

.guru-empty-data {
    padding: 30px 15px !important;
    color: #806b78 !important;
    text-align: center;
}

/* LABEL STATUS */

.guru-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.guru-status-menunggu {
    color: #98620d;
    background: #fff3d9;
}

.guru-status-disetujui {
    color: #267a49;
    background: #e5f8ed;
}

.guru-status-ditolak {
    color: #b83d58;
    background: #ffe9ed;
}

/* TOMBOL DETAIL */

.guru-btn-lihat {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 11px;
    color: #a92f68;
    background: #fce4ef;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.guru-btn-lihat:hover {
    color: #922454;
    background: #f7d2e2;
}

/* RESPONSIF */

@media (max-width: 1200px) {
    .guru-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .guru-welcome {
        padding: 18px;
        margin-bottom: 20px;
    }

    .guru-welcome-logo {
        width: 52px;
        height: 52px;
    }

    .guru-welcome-brand-title {
        font-size: 17px;
    }

    .guru-welcome h2 {
        font-size: 16px;
    }

    .guru-welcome p {
        max-width: 90%;
        font-size: 10px;
    }

    .guru-welcome-decoration {
        right: 10px;
        font-size: 45px;
    }

    .guru-stats-grid {
        gap: 9px;
        margin-bottom: 20px;
    }

    .guru-stat-card {
        gap: 8px;
        padding: 12px 9px;
    }

    .guru-stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .guru-stat-number {
        font-size: 17px;
    }

    .guru-stat-label {
        font-size: 9px;
    }

    .guru-status-grid {
        gap: 7px;
        margin-bottom: 20px;
    }

    .guru-status-card {
        gap: 6px;
        padding: 10px 7px;
    }

    .guru-status-icon {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }

    .guru-status-number {
        font-size: 15px;
    }

    .guru-status-label {
        font-size: 8px;
    }

    .guru-shortcut-grid {
        gap: 9px;
        margin-bottom: 20px;
    }

    .guru-shortcut-card {
        gap: 8px;
        padding: 12px 9px;
    }

    .guru-shortcut-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .guru-shortcut-card strong {
        font-size: 10px;
    }

    .guru-shortcut-card span {
        font-size: 8px;
    }

    .guru-table-card {
        padding: 13px;
    }
}

@media (max-width: 576px) {
    .guru-welcome {
        padding: 15px;
    }

    .guru-welcome-brand {
        gap: 9px;
    }

    .guru-welcome-brand-title {
        font-size: 16px;
    }

    .guru-welcome-brand-subtitle {
        font-size: 8px;
    }

    .guru-welcome h2 {
        font-size: 14px;
    }

    .guru-welcome p {
        font-size: 9px;
    }

    .guru-stats-grid {
        gap: 7px;
    }

    .guru-stat-card {
        gap: 7px;
        padding: 10px 7px;
    }

    .guru-stat-icon {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }

    .guru-stat-number {
        font-size: 15px;
    }

    .guru-stat-label {
        font-size: 8px;
    }

    .guru-status-grid {
        grid-template-columns: 1fr;
    }

    .guru-status-card {
        padding: 11px;
    }

    .guru-status-label {
        font-size: 9px;
    }

    .guru-shortcut-grid {
        grid-template-columns: 1fr;
    }

    .guru-table-card {
        padding: 11px;
    }

    .guru-table-header h3 {
        font-size: 12px;
    }

    .guru-lihat-semua {
        font-size: 9px;
    }
}
</style>

<div class="guru-dashboard">

    <!-- SAMBUTAN -->

    <section class="guru-welcome">

        <div>

            <div class="guru-welcome-brand">

                <div class="guru-welcome-logo">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <div class="guru-welcome-brand-title">IzinLink</div>
                    <div class="guru-welcome-brand-subtitle">
                        Sistem Informasi Izin Keluar Kelas
                    </div>
                </div>

            </div>

            <h2>Selamat Datang, <?= $e($namaGuru); ?>!</h2>

            <p>
                Pantau dan kelola pengajuan izin siswa
                melalui dashboard guru IzinLink.
            </p>

        </div>

        <i class="bi bi-stars guru-welcome-decoration"></i>

    </section>

    <!-- RINGKASAN -->

    <section>

        <h3 class="guru-section-title">Ringkasan Pengajuan</h3>

        <div class="guru-stats-grid">

            <div class="guru-stat-card">
                <div class="guru-stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="guru-stat-number"><?= $e($totalPengajuan); ?></div>
                    <div class="guru-stat-label">Total Pengajuan</div>
                </div>
            </div>

            <div class="guru-stat-card">
                <div class="guru-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="guru-stat-number"><?= $e($totalMenunggu); ?></div>
                    <div class="guru-stat-label">Menunggu</div>
                </div>
            </div>

            <div class="guru-stat-card">
                <div class="guru-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="guru-stat-number"><?= $e($totalDisetujui); ?></div>
                    <div class="guru-stat-label">Disetujui</div>
                </div>
            </div>

            <div class="guru-stat-card">
                <div class="guru-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="guru-stat-number"><?= $e($totalDitolak); ?></div>
                    <div class="guru-stat-label">Ditolak</div>
                </div>
            </div>

        </div>

    </section>

    <!-- STATUS -->

    <section>

        <h3 class="guru-section-title">Status Pengajuan Izin</h3>

        <div class="guru-status-grid">

            <div class="guru-status-card">
                <div class="guru-status-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="guru-status-number"><?= $e($totalMenunggu); ?></div>
                    <div class="guru-status-label">Menunggu</div>
                </div>
            </div>

            <div class="guru-status-card">
                <div class="guru-status-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="guru-status-number"><?= $e($totalDisetujui); ?></div>
                    <div class="guru-status-label">Disetujui</div>
                </div>
            </div>

            <div class="guru-status-card">
                <div class="guru-status-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="guru-status-number"><?= $e($totalDitolak); ?></div>
                    <div class="guru-status-label">Ditolak</div>
                </div>
            </div>

        </div>

    </section>

    <!-- MENU CEPAT -->

    <section>

        <h3 class="guru-section-title">Menu Cepat</h3>

        <div class="guru-shortcut-grid">

            <a href="<?= $e($linkPengajuan); ?>" class="guru-shortcut-card">

                <div class="guru-shortcut-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div>
                    <strong>Pengajuan Izin</strong>
                    <span>Lihat dan kelola pengajuan izin siswa.</span>
                </div>

            </a>

            <a href="<?= $e($linkLaporan); ?>" class="guru-shortcut-card">

                <div class="guru-shortcut-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>

                <div>
                    <strong>Laporan</strong>
                    <span>Lihat laporan pengajuan izin siswa.</span>
                </div>

            </a>

        </div>

    </section>

    <!-- PENGAJUAN TERBARU -->

    <section class="guru-table-card">

        <div class="guru-table-header">

            <h3>
                <i class="bi bi-file-earmark-text"></i>
                Pengajuan Izin Siswa Terbaru
            </h3>

            <a href="<?= $e($linkPengajuan); ?>" class="guru-lihat-semua">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="guru-table-responsive">

            <table class="guru-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Tujuan</th>
                        <th>Alasan</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                        <th>Aksi</th>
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

                            $namaSiswa = $pengajuan['namasiswa']
                                ?? $pengajuan['nama_siswa']
                                ?? $pengajuan['nama']
                                ?? '-';

                            $idPengajuan = (int) (
                                $pengajuan['idpengajuan'] ?? 0
                            );
                            ?>

                            <tr>
                                <td><?= $e($index + 1); ?></td>

                                <td>
                                    <strong><?= $e($namaSiswa); ?></strong>
                                </td>

                                <td><?= $e($pengajuan['tujuan'] ?? '-'); ?></td>

                                <td><?= $e($pengajuan['alasan'] ?? '-'); ?></td>

                                <td><?= $e($waktuKeluar); ?></td>

                                <td>
                                    <span class="guru-status <?= $e($status['class']); ?>">
                                        <?= $e($status['label']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($idPengajuan > 0): ?>
                                        <a
                                            href="<?= $e($baseUrl . '/index.php?halaman=lihatpengajuan&id=' . $idPengajuan); ?>"
                                            class="guru-btn-lihat"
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
                            <td colspan="7" class="guru-empty-data">
                                <i class="bi bi-inbox" style="font-size:25px;"></i>
                                <br>
                                Belum ada pengajuan izin siswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>
