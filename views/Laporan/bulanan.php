
<?php

$daftarLaporan = $daftarLaporan ?? [];

$bulan = (int) ($bulan ?? $_GET['bulan'] ?? date('n'));
$tahun = (int) ($tahun ?? $_GET['tahun'] ?? date('Y'));

if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('n');
}

if ($tahun < 2000 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

$totalPengajuan = (int) ($totalPengajuan ?? count($daftarLaporan));
$totalMenunggu = (int) ($totalMenunggu ?? 0);
$totalDisetujui = (int) ($totalDisetujui ?? 0);
$totalDitolak = (int) ($totalDitolak ?? 0);

$eBulanan = static function ($value): string {
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
};

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$periodeLaporan = $namaBulan[$bulan] . ' ' . $tahun;
$tanggalCetak = date('d-m-Y');

$tanggalCetakLengkap = date('d') . ' ' .
    $namaBulan[(int) date('n')] . ' ' .
    date('Y');

?>

<style>
.bulanan-page {
    width: 100%;
    max-width: 1500px;
    min-width: 0;
    margin: 0 auto;
    padding: 5px 0 25px;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.bulanan-page * {
    box-sizing: border-box;
}

.bulanan-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.bulanan-heading small {
    color: #c4477f;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}

.bulanan-heading h2 {
    margin: 8px 0;
    color: #c4477f;
    font-size: 26px;
    font-weight: 800;
}

.bulanan-heading p {
    margin: 0;
    color: #806b78;
    font-size: 13px;
}

.btn-bulanan,
.btn-cetak-bulanan {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 10px 18px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.btn-bulanan {
    border: none;
    background: linear-gradient(120deg, #c4477f, #d96b9b);
    color: #fff;
}

.btn-bulanan:hover {
    background: #ad376b;
}

.btn-cetak-bulanan {
    border: 1px solid #ead2df;
    background: #fff;
    color: #c4477f;
}

.btn-cetak-bulanan:hover {
    background: #fff1f7;
}

.bulanan-card {
    width: 100%;
    min-width: 0;
    margin-bottom: 20px;
    padding: 22px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .06);
}

.bulanan-card-title {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 20px;
}

.bulanan-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #fce4ef;
    color: #c4477f;
    font-size: 20px;
}

.bulanan-card-title h4 {
    margin: 0;
    color: #49333f;
    font-size: 16px;
    font-weight: 800;
}

.bulanan-card-title p {
    margin: 4px 0 0;
    color: #806b78;
    font-size: 12px;
}

.bulanan-form {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
    align-items: end;
    gap: 16px;
    width: 100%;
}

.bulanan-form-group {
    width: 100%;
    min-width: 0;
}

.bulanan-form-group label {
    display: block;
    margin-bottom: 8px;
    color: #49333f;
    font-size: 12px;
    font-weight: 700;
}

.bulanan-form-group select,
.bulanan-form-group input {
    display: block;
    width: 100%;
    height: 46px;
    padding: 0 13px;
    border: 1px solid #ead8e2;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: #49333f;
    font-family: inherit;
    font-size: 13px;
}

.bulanan-form-group select:focus,
.bulanan-form-group input:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .10);
}

.bulanan-form .btn-bulanan {
    white-space: nowrap;
}

.bulanan-statistik {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    margin-bottom: 20px;
}

.bulanan-stat {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 17px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 15px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .05);
}

.bulanan-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 11px;
    background: #fce4ef;
    color: #c4477f;
    font-size: 19px;
}

.bulanan-stat small {
    display: block;
    color: #806b78;
    font-size: 10px;
}

.bulanan-stat strong {
    display: block;
    margin-top: 3px;
    color: #49333f;
    font-size: 21px;
}

.bulanan-table-card {
    padding: 0;
    overflow: hidden;
}

.bulanan-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px 23px;
    border-bottom: 1px solid #f0dce6;
}

.bulanan-table-header h4 {
    margin: 0;
    color: #49333f;
    font-size: 16px;
    font-weight: 800;
}

.bulanan-table-header p {
    margin: 6px 0 0;
    color: #806b78;
    font-size: 12px;
}

.bulanan-jumlah {
    padding: 8px 13px;
    border-radius: 25px;
    background: #fff1f7;
    color: #c4477f;
    font-size: 11px;
    font-weight: 800;
}

.bulanan-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.bulanan-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.bulanan-table th {
    padding: 14px 16px;
    background: #fff1f7;
    color: #80536a;
    text-align: left;
    font-size: 11px;
    white-space: nowrap;
}

.bulanan-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f2e4eb;
    color: #65515e;
    font-size: 11px;
    vertical-align: middle;
}

.bulanan-table tr:last-child td {
    border-bottom: none;
}

.bulanan-kosong {
    padding: 35px !important;
    text-align: center;
    color: #806b78 !important;
}

.bulanan-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.bulanan-status.menunggu {
    background: #fff3d9;
    color: #98620d;
}

.bulanan-status.disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.bulanan-status.ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

.bulanan-cetak {
    display: none;
}

@media(max-width: 1100px) {
    .bulanan-statistik {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .bulanan-heading h2 {
        font-size: 22px;
    }

    .bulanan-heading .btn-cetak-bulanan {
        width: 100%;
    }

    .bulanan-card {
        padding: 15px;
    }

    .bulanan-form {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .bulanan-form .btn-bulanan {
        width: 100%;
    }

    .bulanan-statistik {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .bulanan-stat {
        padding: 12px 9px;
        gap: 8px;
    }

    .bulanan-stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .bulanan-stat strong {
        font-size: 17px;
    }

    .bulanan-table-header {
        padding: 15px;
    }
}

@page {
    size: A4 portrait;
    margin: 15mm;
}

@media print {
    html,
    body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    body * {
        visibility: hidden !important;
    }

    .bulanan-cetak,
    .bulanan-cetak * {
        visibility: visible !important;
    }

    .izin-sidebar,
    .izin-sidebar-spacer,
    .izin-sidebar-overlay,
    .izin-mobile-toggle,
    .izin-navbar,
    .izin-layout-navbar,
    .admin-topbar,
    .admin-footer,
    .bulanan-web {
        display: none !important;
    }

    .izin-layout-main,
    .bulanan-page {
        display: block !important;
        position: static !important;
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
        background: #fff !important;
    }

    .bulanan-cetak {
        display: block !important;
        position: static !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        color: #222 !important;
        background: #fff !important;
        font-family: Arial, sans-serif !important;
        font-size: 11px !important;
    }

    .cetak-kop-bulanan {
        text-align: center;
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 3px double #333;
    }

    .cetak-kop-bulanan h1 {
        margin: 0 0 5px;
        font-size: 19px;
        text-transform: uppercase;
    }

    .cetak-kop-bulanan p {
        margin: 3px 0;
        font-size: 11px;
    }

    .cetak-judul-bulanan {
        margin: 20px 0;
        text-align: center;
    }

    .cetak-judul-bulanan h2 {
        margin: 0 0 6px;
        font-size: 15px;
    }

    .cetak-judul-bulanan h3 {
        margin: 0;
        font-size: 13px;
    }

    .cetak-periode-bulanan {
        margin: 18px 0 12px;
        font-size: 11px;
    }

    .cetak-tabel-bulanan {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 9px;
    }

    .cetak-tabel-bulanan thead {
        display: table-header-group;
    }

    .cetak-tabel-bulanan tr {
        page-break-inside: avoid !important;
    }

    .cetak-tabel-bulanan th,
    .cetak-tabel-bulanan td {
        padding: 8px 5px;
        border: 1px solid #333;
        text-align: center;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .cetak-tabel-bulanan th {
        background: #eee !important;
        color: #111 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .cetak-rekap-bulanan {
        width: 65%;
        margin-top: 20px;
        border-collapse: collapse;
        font-size: 11px;
        page-break-inside: avoid;
    }

    .cetak-rekap-bulanan td {
        padding: 6px 5px;
    }

    .cetak-penutup-bulanan {
        display: flex !important;
        justify-content: flex-end;
        margin-top: 35px;
        text-align: center;
        font-size: 11px;
        page-break-inside: avoid !important;
    }

    .cetak-ttd-bulanan {
        width: 220px;
    }

    .ruang-ttd-bulanan {
        height: 65px;
    }

    .cetak-waktu-bulanan {
        margin-top: 25px;
        font-size: 9px;
    }
}
</style>

<div class="bulanan-page">

    <div class="bulanan-web">

        <div class="bulanan-heading">
            <div>
                <small>
                    <i class="bi bi-calendar-month"></i>
                    PENGELOLAAN LAPORAN
                </small>

                <h2>Laporan Bulanan</h2>

                <p>Laporan pengajuan izin berdasarkan bulan.</p>
            </div>

            <button
                type="button"
                class="btn-cetak-bulanan"
                onclick="window.print()"
            >
                <i class="bi bi-printer"></i>
                Cetak Laporan
            </button>
        </div>

        <section class="bulanan-card bulanan-filter">

            <div class="bulanan-card-title">
                <div class="bulanan-card-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <h4>Filter Laporan</h4>
                    <p>Pilih bulan dan tahun untuk melihat laporan.</p>
                </div>
            </div>

            <form action="index.php" method="GET" class="bulanan-form">

                <input
                    type="hidden"
                    name="halaman"
                    value="laporanbulanan"
                >

                <div class="bulanan-form-group">
                    <label for="bulan">Pilih Bulan</label>

                    <select name="bulan" id="bulan" required>
                        <?php foreach ($namaBulan as $nomor => $nama): ?>
                            <option
                                value="<?= $nomor; ?>"
                                <?= $bulan === $nomor ? 'selected' : ''; ?>
                            >
                                <?= $eBulanan($nama); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="bulanan-form-group">
                    <label for="tahun">Pilih Tahun</label>

                    <input
                        type="number"
                        name="tahun"
                        id="tahun"
                        min="2000"
                        max="2100"
                        value="<?= $tahun; ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn-bulanan">
                    <i class="bi bi-search"></i>
                    Tampilkan Laporan
                </button>

            </form>
        </section>

        <?php
        $statistikBulanan = [
            ['Total Pengajuan', $totalPengajuan, 'bi-file-earmark-text'],
            ['Menunggu', $totalMenunggu, 'bi-hourglass-split'],
            ['Disetujui', $totalDisetujui, 'bi-check-circle'],
            ['Ditolak', $totalDitolak, 'bi-x-circle']
        ];
        ?>

        <section class="bulanan-statistik">
            <?php foreach ($statistikBulanan as $stat): ?>
                <div class="bulanan-stat">
                    <div class="bulanan-stat-icon">
                        <i class="bi <?= $eBulanan($stat[2]); ?>"></i>
                    </div>

                    <div>
                        <small><?= $eBulanan($stat[0]); ?></small>
                        <strong><?= $eBulanan($stat[1]); ?></strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="bulanan-card bulanan-table-card">

            <div class="bulanan-table-header">
                <div>
                    <h4>
                        <i class="bi bi-table" style="color:#c4477f;"></i>
                        Data Pengajuan Izin
                    </h4>

                    <p>
                        Periode:
                        <strong style="color:#c4477f;">
                            <?= $eBulanan($periodeLaporan); ?>
                        </strong>
                    </p>
                </div>

                <span class="bulanan-jumlah">
                    <?= $totalPengajuan; ?> Pengajuan
                </span>
            </div>

            <div class="bulanan-table-wrap">
                <table class="bulanan-table">
                    <thead>
                        <tr>
                            <th style="width:7%;">No.</th>
                            <th style="width:25%;">Nama Siswa</th>
                            <th style="width:18%;">Tujuan</th>
                            <th style="width:30%;">Waktu Keluar</th>
                            <th style="width:20%;">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($daftarLaporan)): ?>
                            <?php foreach ($daftarLaporan as $i => $item): ?>
                                <?php
                                $status = $item['status'] ?? 'Menunggu';
                                $statusClass = strtolower(trim($status));
                                $waktu = $item['waktukeluar'] ?? '-';
                                $waktuFormat = strtotime($waktu);
                                ?>

                                <tr>
                                    <td><?= $i + 1; ?></td>

                                    <td>
                                        <strong>
                                            <?= $eBulanan($item['namasiswa'] ?? '-'); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= $eBulanan($item['tujuan'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?= $waktuFormat
                                            ? $eBulanan(date('d-m-Y H:i:s', $waktuFormat))
                                            : $eBulanan($waktu); ?>
                                    </td>

                                    <td>
                                        <span class="bulanan-status <?= $eBulanan($statusClass); ?>">
                                            <?= $eBulanan($status); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="bulanan-kosong">
                                    Belum ada pengajuan pada bulan tersebut.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </div>

    <section class="bulanan-cetak">

        <header class="cetak-kop-bulanan">
            <h1>SMKN 1 KARANG BARU</h1>
            <p>Sistem Informasi Izin Keluar Kelas</p>
            <p>Layanan Administrasi Izin Keluar Kelas</p>
        </header>

        <div class="cetak-judul-bulanan">
            <h2>Laporan Administrasi Izin Siswa</h2>
            <h3>Laporan Pengajuan Izin Bulanan</h3>
        </div>

        <p class="cetak-periode-bulanan">
            Periode:
            <strong><?= $eBulanan($periodeLaporan); ?></strong>
        </p>

        <table class="cetak-tabel-bulanan">
            <thead>
                <tr>
                    <th style="width:7%;">No.</th>
                    <th style="width:25%;">Nama Siswa</th>
                    <th style="width:18%;">Tujuan</th>
                    <th style="width:30%;">Waktu Keluar</th>
                    <th style="width:20%;">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($daftarLaporan)): ?>
                    <?php foreach ($daftarLaporan as $i => $item): ?>
                        <?php
                        $statusCetak = $item['status'] ?? 'Menunggu';
                        $waktuCetak = $item['waktukeluar'] ?? '-';
                        $waktuCetakFormat = strtotime($waktuCetak);
                        ?>

                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= $eBulanan($item['namasiswa'] ?? '-'); ?></td>
                            <td><?= $eBulanan($item['tujuan'] ?? '-'); ?></td>
                            <td>
                                <?= $waktuCetakFormat
                                    ? $eBulanan(date('d-m-Y H:i:s', $waktuCetakFormat))
                                    : $eBulanan($waktuCetak); ?>
                            </td>
                            <td><?= $eBulanan($statusCetak); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">
                            Belum ada pengajuan pada bulan tersebut.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="cetak-rekap-bulanan">
            <tbody>
                <tr>
                    <td>Total Pengajuan</td>
                    <td>:</td>
                    <td><strong><?= $totalPengajuan; ?> Pengajuan</strong></td>
                </tr>
                <tr>
                    <td>Menunggu</td>
                    <td>:</td>
                    <td><?= $totalMenunggu; ?> Pengajuan</td>
                </tr>
                <tr>
                    <td>Disetujui</td>
                    <td>:</td>
                    <td><?= $totalDisetujui; ?> Pengajuan</td>
                </tr>
                <tr>
                    <td>Ditolak</td>
                    <td>:</td>
                    <td><?= $totalDitolak; ?> Pengajuan</td>
                </tr>
            </tbody>
        </table>

        <div class="cetak-penutup-bulanan">
            <div class="cetak-ttd-bulanan">
                <p>Karang Baru, <?= $eBulanan($tanggalCetakLengkap); ?></p>
                <p>Mengetahui,</p>
                <p>Admin IzinLink</p>
                <div class="ruang-ttd-bulanan"></div>
                <strong>( ................................ )</strong>
            </div>
        </div>

        <p class="cetak-waktu-bulanan">
            Dicetak pada: <?= $eBulanan($tanggalCetak); ?>
        </p>

    </section>

</div>
