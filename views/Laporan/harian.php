
<?php

$daftarLaporan = $daftarLaporan ?? [];
$tanggalLaporan = $tanggal ?? ($_GET['tanggal'] ?? date('Y-m-d'));

$formatTanggal = strtotime($tanggalLaporan);

if ($formatTanggal === false) {
    $tanggalLaporan = date('Y-m-d');
    $formatTanggal = time();
}

$totalPengajuan = (int) ($totalPengajuan ?? count($daftarLaporan));
$totalMenunggu = (int) ($totalMenunggu ?? 0);
$totalDisetujui = (int) ($totalDisetujui ?? 0);
$totalDitolak = (int) ($totalDitolak ?? 0);

$eLaporan = static function ($value): string {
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

$tanggalCetak = date('d-m-Y');

$tanggalCetakLengkap = date('d') . ' ' .
    $namaBulan[(int) date('n')] . ' ' .
    date('Y');

$tanggalLaporanCetak = date('d', $formatTanggal) . ' ' .
    $namaBulan[(int) date('n', $formatTanggal)] . ' ' .
    date('Y', $formatTanggal);

?>

<style>
.laporan-page,
.laporan-page * {
    box-sizing: border-box;
}

.laporan-page {
    width: 100%;
    max-width: 1600px;
    min-width: 0;
    margin: 0 auto;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.laporan-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 24px;
}

.laporan-heading small {
    color: #c4477f;
    font-weight: 800;
    letter-spacing: 1px;
    font-size: 11px;
}

.laporan-heading h2 {
    margin: 8px 0;
    color: #c4477f;
    font-size: 25px;
    font-weight: 800;
}

.laporan-heading p {
    margin: 0;
    color: #806b78;
    font-size: 12px;
}

.laporan-card {
    width: 100%;
    min-width: 0;
    margin-bottom: 20px;
    padding: 23px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(160,65,112,.06);
}

.laporan-card-title {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 19px;
}

.laporan-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #fce4ef;
    color: #c4477f;
    font-size: 20px;
}

.laporan-card-title h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}

.laporan-card-title p {
    margin: 4px 0 0;
    color: #806b78;
    font-size: 11px;
}

.laporan-form {
    display: flex;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 13px;
}

.laporan-form .form-group {
    width: min(340px, 100%);
    min-width: 0;
}

.laporan-form label {
    display: block;
    margin-bottom: 8px;
    font-size: 12px;
    font-weight: 700;
}

.laporan-form input {
    display: block;
    width: 100%;
    min-height: 44px;
    padding: 10px 13px;
    border: 1px solid #ead8e2;
    border-radius: 9px;
    outline: none;
    color: #49333f;
    background: #fff;
    font-family: inherit;
    font-size: 12px;
}

.laporan-form input:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217,87,145,.10);
}

.btn-laporan,
.btn-cetak {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 10px 18px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: .2s;
}

.btn-laporan {
    border: 0;
    background: linear-gradient(120deg,#c4477f,#d96b9b);
    color: #fff;
}

.btn-laporan:hover {
    background: #ad356c;
    color: #fff;
}

.btn-cetak {
    border: 1px solid #ead2df;
    background: #fff;
    color: #c4477f;
}

.btn-cetak:hover {
    background: #fff1f7;
}

.laporan-statistik {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    margin-bottom: 20px;
}

.laporan-stat {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 17px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 14px;
    box-shadow: 0 5px 22px rgba(160,65,112,.05);
}

.laporan-stat-icon {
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

.laporan-stat small {
    display: block;
    color: #806b78;
    font-size: 10px;
}

.laporan-stat strong {
    display: block;
    margin-top: 3px;
    color: #49333f;
    font-size: 21px;
}

.laporan-table-card {
    width: 100%;
    min-width: 0;
    padding: 0;
    overflow: hidden;
}

.laporan-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px 23px;
    border-bottom: 1px solid #f0dce6;
}

.laporan-table-header h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}

.laporan-table-header p {
    margin: 6px 0 0;
    color: #806b78;
    font-size: 11px;
}

.laporan-jumlah {
    padding: 8px 13px;
    border-radius: 25px;
    background: #fff1f7;
    color: #c4477f;
    font-size: 10px;
    font-weight: 800;
}

.laporan-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.laporan-table {
    width: 100%;
    min-width: 620px;
    border-collapse: collapse;
}

.laporan-table th {
    padding: 14px 16px;
    background: #fff1f7;
    color: #80536a;
    text-align: left;
    font-size: 11px;
    white-space: nowrap;
}

.laporan-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f2e4eb;
    color: #65515e;
    font-size: 11px;
}

.laporan-table tbody tr:hover {
    background: #fffafd;
}

.laporan-table tr:last-child td {
    border-bottom: 0;
}

.laporan-kosong {
    padding: 35px !important;
    text-align: center;
    color: #806b78 !important;
}

.laporan-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.laporan-status.menunggu {
    background: #fff3d9;
    color: #98620d;
}

.laporan-status.disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.laporan-status.ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

.laporan-cetak {
    display: none;
}

@media(max-width:1200px) {
    .laporan-statistik {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:600px) {
    .laporan-heading h2 {
        font-size: 21px;
    }

    .laporan-heading p {
        font-size: 11px;
    }

    .laporan-heading .btn-cetak {
        width: 100%;
    }

    .laporan-card {
        padding: 15px;
    }

    .laporan-statistik {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .laporan-stat {
        padding: 12px 9px;
        gap: 8px;
    }

    .laporan-stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .laporan-stat strong {
        font-size: 17px;
    }

    .laporan-form .form-group,
    .laporan-form .btn-laporan {
        width: 100%;
    }

    .laporan-table-header {
        padding: 15px;
    }
}

/* CETAK LAPORAN A4 */

@page {
    size: A4 portrait;
    margin: 15mm;
}

@media print {
    body * {
        visibility: hidden !important;
    }

    .laporan-cetak,
    .laporan-cetak * {
        visibility: visible !important;
    }

    .laporan-cetak {
        display: block !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        color: #222 !important;
        font-family: Arial, sans-serif !important;
        font-size: 11px !important;
    }

    .laporan-web,
    .izin-sidebar,
    .izin-sidebar-spacer,
    .izin-sidebar-overlay,
    .izin-mobile-toggle,
    .admin-topbar,
    .admin-footer {
        display: none !important;
    }

    .cetak-kop {
        text-align: center;
        padding-bottom: 12px;
        border-bottom: 3px double #333;
        margin-bottom: 20px;
    }

    .cetak-kop h1 {
        margin: 0 0 5px;
        font-size: 19px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .cetak-kop p {
        margin: 3px 0;
        font-size: 11px;
    }

    .cetak-judul {
        text-align: center;
        margin: 20px 0;
    }

    .cetak-judul h2 {
        margin: 0 0 6px;
        font-size: 15px;
        text-transform: uppercase;
    }

    .cetak-judul h3 {
        margin: 0;
        font-size: 13px;
        text-transform: uppercase;
    }

    .cetak-tanggal {
        margin: 18px 0 12px;
        font-size: 11px;
    }

    .cetak-tabel {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 9px;
    }

    .cetak-tabel thead {
        display: table-header-group;
    }

    .cetak-tabel tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .cetak-tabel th,
    .cetak-tabel td {
        border: 1px solid #333;
        padding: 8px 5px;
        text-align: center;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .cetak-tabel th {
        background: #eee !important;
        color: #111 !important;
        font-weight: bold;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .cetak-tabel td {
        color: #222 !important;
    }

    .cetak-rekap {
        width: 65%;
        margin-top: 20px;
        border-collapse: collapse;
        font-size: 11px;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .cetak-rekap td {
        padding: 6px 5px;
        vertical-align: top;
    }

    .cetak-penutup {
        display: flex !important;
        justify-content: flex-end;
        margin-top: 35px;
        text-align: center;
        font-size: 11px;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .cetak-ttd {
        width: 220px;
    }

    .cetak-ttd .ruang-ttd {
        height: 65px;
    }

    .cetak-ttd strong {
        display: block;
    }

    .cetak-waktu {
        font-size: 9px;
        margin-top: 25px;
    }
}
</style>

<div class="laporan-page">

    <div class="laporan-web">

        <div class="laporan-heading">
            <div>
                <small>
                    <i class="bi bi-clipboard-data"></i>
                    PENGELOLAAN LAPORAN
                </small>

                <h2>Laporan Harian</h2>

                <p>
                    Laporan pengajuan izin siswa berdasarkan tanggal.
                </p>
            </div>

            <button
                class="btn-cetak"
                type="button"
                onclick="window.print()"
            >
                <i class="bi bi-printer"></i>
                Cetak Laporan
            </button>
        </div>

        <section class="laporan-card laporan-filter">

            <div class="laporan-card-title">
                <div class="laporan-card-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <h4>Filter Laporan</h4>
                    <p>Pilih tanggal untuk melihat laporan pengajuan izin.</p>
                </div>
            </div>

            <form action="index.php" method="GET" class="laporan-form">

                <input
                    type="hidden"
                    name="halaman"
                    value="laporanharian"
                >

                <div class="form-group">
                    <label for="tanggal">Pilih Tanggal</label>

                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="<?= $eLaporan($tanggalLaporan); ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn-laporan">
                    <i class="bi bi-search"></i>
                    Tampilkan Laporan
                </button>

            </form>
        </section>

        <section class="laporan-statistik">

            <?php
            $statistik = [
                ['Total Pengajuan', $totalPengajuan, 'bi-file-earmark-text'],
                ['Menunggu', $totalMenunggu, 'bi-hourglass-split'],
                ['Disetujui', $totalDisetujui, 'bi-check-circle'],
                ['Ditolak', $totalDitolak, 'bi-x-circle']
            ];
            ?>

            <?php foreach ($statistik as $stat): ?>
                <div class="laporan-stat">

                    <div class="laporan-stat-icon">
                        <i class="bi <?= $eLaporan($stat[2]); ?>"></i>
                    </div>

                    <div>
                        <small><?= $eLaporan($stat[0]); ?></small>
                        <strong><?= $eLaporan($stat[1]); ?></strong>
                    </div>

                </div>
            <?php endforeach; ?>

        </section>

        <section class="laporan-card laporan-table-card">

            <div class="laporan-table-header">

                <div>
                    <h4>
                        <i class="bi bi-table" style="color:#c4477f;"></i>
                        Data Pengajuan Izin
                    </h4>

                    <p>
                        Tanggal laporan:
                        <strong style="color:#c4477f;">
                            <?= $eLaporan($tanggalLaporanCetak); ?>
                        </strong>
                    </p>
                </div>

                <span class="laporan-jumlah">
                    <?= $totalPengajuan; ?> Data
                </span>

            </div>

            <div class="laporan-table-wrap">

                <table class="laporan-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Tujuan</th>
                            <th>Waktu Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarLaporan)): ?>

                            <?php foreach ($daftarLaporan as $i => $item): ?>

                                <?php
                                $status = $item['status'] ?? 'Menunggu';
                                $statusClass = strtolower($status);
                                $waktu = $item['waktukeluar'] ?? '-';
                                $waktuFormat = strtotime((string) $waktu);
                                ?>

                                <tr>
                                    <td><?= $i + 1; ?></td>

                                    <td>
                                        <strong>
                                            <?= $eLaporan($item['namasiswa'] ?? '-'); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= $eLaporan($item['tujuan'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?= $waktuFormat !== false
                                            ? $eLaporan(date('d-m-Y H:i', $waktuFormat))
                                            : $eLaporan($waktu); ?>
                                    </td>

                                    <td>
                                        <span class="laporan-status <?= $eLaporan($statusClass); ?>">
                                            <?= $eLaporan($status); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="laporan-kosong">
                                    Belum ada pengajuan pada tanggal tersebut.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>
        </section>

    </div>

    <!-- KHUSUS CETAK -->

    <section class="laporan-cetak">

        <header class="cetak-kop">
            <h1>SMKN 1 KARANG BARU</h1>
            <p>Sistem Informasi Izin Keluar Kelas</p>
            <p>Layanan Administrasi Izin Keluar Kelas</p>
        </header>

        <div class="cetak-judul">
            <h2>Laporan Administrasi Izin Siswa</h2>
            <h3>Laporan Pengajuan Izin Harian</h3>
        </div>

        <p class="cetak-tanggal">
            Tanggal:
            <strong><?= $eLaporan($tanggalLaporanCetak); ?></strong>
        </p>

        <table class="cetak-tabel">
            <thead>
                <tr>
                    <th style="width:6%;">No.</th>
                    <th style="width:24%;">Nama Siswa</th>
                    <th style="width:17%;">Tujuan</th>
                    <th style="width:23%;">Waktu Keluar</th>
                    <th style="width:15%;">Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($daftarLaporan)): ?>

                    <?php foreach ($daftarLaporan as $i => $item): ?>

                        <?php
                        $statusCetak = $item['status'] ?? 'Menunggu';
                        $waktuCetak = $item['waktukeluar'] ?? '-';
                        $waktuCetakFormat = strtotime((string) $waktuCetak);
                        ?>

                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= $eLaporan($item['namasiswa'] ?? '-'); ?></td>
                            <td><?= $eLaporan($item['tujuan'] ?? '-'); ?></td>
                            <td>
                                <?= $waktuCetakFormat !== false
                                    ? $eLaporan(date('d-m-Y H:i', $waktuCetakFormat))
                                    : $eLaporan($waktuCetak); ?>
                            </td>
                            <td><?= $eLaporan($statusCetak); ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">Belum ada pengajuan pada tanggal ini.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

        <table class="cetak-rekap">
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

        <div class="cetak-penutup">
            <div class="cetak-ttd">
                <p>Karang Baru, <?= $eLaporan($tanggalCetakLengkap); ?></p>
                <p>Mengetahui,</p>
                <p>Admin IzinLink</p>
                <div class="ruang-ttd"></div>
                <strong>( ................................ )</strong>
            </div>
        </div>

        <p class="cetak-waktu">
            Dicetak pada: <?= $eLaporan($tanggalCetak); ?>
        </p>

    </section>

</div>
