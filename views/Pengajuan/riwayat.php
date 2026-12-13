
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| DATA HALAMAN
|--------------------------------------------------------------------------
*/

$daftarPengajuan = isset($daftarPengajuan) && is_array($daftarPengajuan)
    ? $daftarPengajuan
    : [];

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$totalPengajuan = count($daftarPengajuan);
$totalMenunggu = 0;
$totalDisetujui = 0;
$totalDitolak = 0;

foreach ($daftarPengajuan as $item) {
    $status = strtolower(trim((string) ($item['status'] ?? '')));

    if ($status === 'menunggu') {
        $totalMenunggu++;
    } elseif ($status === 'disetujui') {
        $totalDisetujui++;
    } elseif ($status === 'ditolak') {
        $totalDitolak++;
    }
}

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

/*
|--------------------------------------------------------------------------
| LINK
|--------------------------------------------------------------------------
*/

$linkPengajuan = $baseUrl . '/index.php?halaman=tambahpengajuan';

/*
|--------------------------------------------------------------------------
| FORMAT STATUS
|--------------------------------------------------------------------------
*/

$formatStatus = static function ($status): array {
    $status = strtolower(trim((string) $status));

    if ($status === 'disetujui') {
        return [
            'label' => 'Disetujui',
            'class' => 'riwayat-status-disetujui'
        ];
    }

    if ($status === 'ditolak') {
        return [
            'label' => 'Ditolak',
            'class' => 'riwayat-status-ditolak'
        ];
    }

    return [
        'label' => 'Menunggu',
        'class' => 'riwayat-status-menunggu'
    ];
};

/*
|--------------------------------------------------------------------------
| PESAN
|--------------------------------------------------------------------------
*/

$pesan = $_GET['pesan'] ?? '';

?>

<style>
/* =====================================================
   RIWAYAT PENGAJUAN
   CSS HANYA BERLAKU PADA KONTEN RIWAYAT
===================================================== */

.riwayat-page {
    width: 100%;
    min-width: 0;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.riwayat-page *,
.riwayat-page *::before,
.riwayat-page *::after {
    box-sizing: border-box;
}

.riwayat-page a {
    text-decoration: none;
}

/* JUDUL */

.riwayat-page .riwayat-heading {
    margin-bottom: 24px;
}

.riwayat-page .riwayat-title {
    margin: 0;
    color: #49333f;
    font-size: 22px;
    font-weight: 800;
}

.riwayat-page .riwayat-description {
    margin: 7px 0 0;
    color: #806b78;
    font-size: 12px;
    line-height: 1.7;
}

/* PESAN */

.riwayat-page .riwayat-message {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 20px;
    border: 1px solid #f0d1df;
    border-radius: 11px;
    background: #fce4ef;
    color: #a92f68;
    font-size: 12px;
    font-weight: 600;
}

/* JUDUL BAGIAN */

.riwayat-page .riwayat-section-title {
    margin: 0 0 15px;
    color: #49333f;
    font-size: 16px;
    font-weight: 800;
}

/* RINGKASAN */

.riwayat-page .riwayat-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.riwayat-page .riwayat-stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 18px;
    background: #ffffff;
    border: 1px solid #f0dce6;
    border-radius: 14px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, 0.06);
}

.riwayat-page .riwayat-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    border-radius: 12px;
    background: #fce4ef;
    color: #a92f68;
    font-size: 20px;
}

.riwayat-page .riwayat-stat-number {
    color: #49333f;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.3;
}

.riwayat-page .riwayat-stat-label {
    margin-top: 4px;
    color: #806b78;
    font-size: 10px;
}

/* KARTU TABEL */

.riwayat-page .riwayat-table-card {
    width: 100%;
    min-width: 0;
    padding: 21px;
    background: #ffffff;
    border: 1px solid #f0dce6;
    border-radius: 15px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, 0.06);
}

.riwayat-page .riwayat-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 17px;
}

.riwayat-page .riwayat-table-title {
    margin: 0;
    color: #49333f;
    font-size: 15px;
    font-weight: 800;
}

.riwayat-page .riwayat-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 15px;
    border: 0;
    border-radius: 9px;
    background: #c4477f;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    transition: background 0.2s ease;
}

.riwayat-page .riwayat-button:hover {
    background: #a92f68;
    color: #ffffff;
}

/* TABEL */

.riwayat-page .riwayat-table-responsive {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
    border-radius: 9px;
}

.riwayat-page .riwayat-table {
    width: 100%;
    min-width: 620px;
    margin: 0;
    border-collapse: collapse;
}

.riwayat-page .riwayat-table th {
    padding: 13px;
    background: #fff1f7;
    color: #80536a;
    text-align: left;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.riwayat-page .riwayat-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #f2e4eb;
    color: #65515e;
    font-size: 11px;
    vertical-align: middle;
}

.riwayat-page .riwayat-table tbody tr:last-child td {
    border-bottom: none;
}

.riwayat-page .riwayat-table tbody tr:hover td {
    background: #fffafd;
}

/* STATUS */

.riwayat-page .riwayat-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.riwayat-page .riwayat-status-menunggu {
    background: #fff3d9;
    color: #98620d;
}

.riwayat-page .riwayat-status-disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.riwayat-page .riwayat-status-ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

/* DATA KOSONG */

.riwayat-page .riwayat-empty {
    padding: 38px 15px !important;
    text-align: center;
    color: #806b78 !important;
}

.riwayat-page .riwayat-empty i {
    display: block;
    margin-bottom: 10px;
    color: #c4477f;
    font-size: 30px;
}

.riwayat-page .riwayat-empty-text {
    font-size: 12px;
    font-weight: 600;
}

/* RESPONSIF */

@media (max-width: 1100px) {
    .riwayat-page .riwayat-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .riwayat-page .riwayat-title {
        font-size: 19px;
    }

    .riwayat-page .riwayat-description {
        font-size: 11px;
    }

    .riwayat-page .riwayat-stats {
        gap: 10px;
    }

    .riwayat-page .riwayat-stat-card {
        gap: 9px;
        padding: 12px 10px;
    }

    .riwayat-page .riwayat-stat-icon {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
        font-size: 16px;
    }

    .riwayat-page .riwayat-stat-number {
        font-size: 18px;
    }

    .riwayat-page .riwayat-stat-label {
        font-size: 9px;
    }

    .riwayat-page .riwayat-table-card {
        padding: 14px;
    }

    .riwayat-page .riwayat-table-header {
        align-items: flex-start;
    }
}
</style>

<div class="riwayat-page">

    <!-- JUDUL HALAMAN -->

    <div class="riwayat-heading">
        <h1 class="riwayat-title">Riwayat Pengajuan</h1>

        <p class="riwayat-description">
            Lihat semua riwayat izin keluar kelas kamu.
        </p>
    </div>

    <!-- PESAN -->

    <?php if ($pesan === 'tambahberhasil'): ?>

        <div class="riwayat-message">
            <i class="bi bi-check-circle-fill"></i>
            Pengajuan izin berhasil dikirim.
        </div>

    <?php elseif ($pesan === 'editberhasil'): ?>

        <div class="riwayat-message">
            <i class="bi bi-check-circle-fill"></i>
            Pengajuan izin berhasil diperbarui.
        </div>

    <?php elseif ($pesan === 'hapusberhasil'): ?>

        <div class="riwayat-message">
            <i class="bi bi-check-circle-fill"></i>
            Pengajuan izin berhasil dihapus.
        </div>

    <?php elseif ($pesan === 'gagal'): ?>

        <div class="riwayat-message">
            <i class="bi bi-exclamation-circle-fill"></i>
            Pengajuan tidak berhasil diproses. Silakan coba kembali.
        </div>

    <?php endif; ?>

    <!-- RINGKASAN -->

    <section>

        <h2 class="riwayat-section-title">
            Ringkasan Pengajuan Izin
        </h2>

        <div class="riwayat-stats">

            <div class="riwayat-stat-card">
                <div class="riwayat-stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div>
                    <div class="riwayat-stat-number">
                        <?= $e($totalPengajuan); ?>
                    </div>

                    <div class="riwayat-stat-label">
                        Total Pengajuan
                    </div>
                </div>
            </div>

            <div class="riwayat-stat-card">
                <div class="riwayat-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div>
                    <div class="riwayat-stat-number">
                        <?= $e($totalMenunggu); ?>
                    </div>

                    <div class="riwayat-stat-label">
                        Menunggu
                    </div>
                </div>
            </div>

            <div class="riwayat-stat-card">
                <div class="riwayat-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <div class="riwayat-stat-number">
                        <?= $e($totalDisetujui); ?>
                    </div>

                    <div class="riwayat-stat-label">
                        Disetujui
                    </div>
                </div>
            </div>

            <div class="riwayat-stat-card">
                <div class="riwayat-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div>
                    <div class="riwayat-stat-number">
                        <?= $e($totalDitolak); ?>
                    </div>

                    <div class="riwayat-stat-label">
                        Ditolak
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- DAFTAR RIWAYAT -->

    <section class="riwayat-table-card">

        <div class="riwayat-table-header">

            <h2 class="riwayat-table-title">
                Daftar Riwayat Izin
            </h2>

            <a
                href="<?= $e($linkPengajuan); ?>"
                class="riwayat-button"
            >
                <i class="bi bi-plus-circle"></i>
                Ajukan Izin
            </a>

        </div>

        <div class="riwayat-table-responsive">

            <table class="riwayat-table">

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
                                $waktuKeluar !== '-' &&
                                strtotime((string) $waktuKeluar) !== false
                            ) {
                                $waktuKeluar = date(
                                    'd-m-Y H:i',
                                    strtotime((string) $waktuKeluar)
                                );
                            }
                            ?>

                            <tr>

                                <td>
                                    <?= $e($index + 1); ?>
                                </td>

                                <td>
                                    <?= $e($pengajuan['tujuan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= $e($pengajuan['alasan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= $e($waktuKeluar); ?>
                                </td>

                                <td>
                                    <span class="riwayat-status <?= $e($status['class']); ?>">
                                        <?= $e($status['label']); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="riwayat-empty">
                                <i class="bi bi-inbox"></i>

                                <div class="riwayat-empty-text">
                                    Belum ada pengajuan izin.
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>
