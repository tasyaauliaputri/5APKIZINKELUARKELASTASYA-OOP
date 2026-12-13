
<?php

$daftarLaporan = isset($daftarLaporan) && is_array($daftarLaporan)
    ? $daftarLaporan
    : [];

$tahunLaporan = (int) ($tahunLaporan ?? ($_GET['tahun'] ?? date('Y')));

$totalPengajuan = count($daftarLaporan);

$totalMenunggu = 0;
$totalDisetujui = 0;
$totalDitolak = 0;

foreach ($daftarLaporan as $laporan) {
    $status = $laporan['status'] ?? 'Menunggu';

    if ($status === 'Menunggu') {
        $totalMenunggu++;
    } elseif ($status === 'Disetujui') {
        $totalDisetujui++;
    } elseif ($status === 'Ditolak') {
        $totalDitolak++;
    }
}

if (!function_exists('eTahunan')) {
    function eTahunan($nilai): string
    {
        return htmlspecialchars(
            (string) ($nilai ?? '-'),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

$tanggalCetak = date('d-m-Y');

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

?>

<style>
/* =====================================================
   LAPORAN TAHUNAN
   Mengikuti layout utama dari layout.php
===================================================== */

.tahunan-web,
.tahunan-web * {
    box-sizing: border-box;
}

.tahunan-web {
    width: 100%;
    max-width: 1500px;
    min-width: 0;
    margin: 0 auto;
    color: #493943;
    font-family: 'Poppins', sans-serif;
}

/* JUDUL */

.tahunan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    width: 100%;
    margin-bottom: 22px;
}

.tahunan-header h2 {
    color: #c65380;
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 5px;
}

.tahunan-header p {
    color: #8b7881;
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
}

/* TOMBOL */

.tahunan-btn-cetak,
.tahunan-btn-tampilkan {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border: none;
    border-radius: 10px;
    padding: 11px 18px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.tahunan-btn-cetak {
    color: #c65380;
    background: white;
    border: 1px solid #edc5d7;
}

.tahunan-btn-cetak:hover {
    background: #fff0f6;
}

.tahunan-btn-tampilkan {
    color: white;
    background: #d95791;
}

.tahunan-btn-tampilkan:hover {
    background: #bd4379;
}

/* FILTER */

.tahunan-filter,
.tahunan-data {
    width: 100%;
    min-width: 0;
    background: white;
    border: 1px solid #f3dce7;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(150, 80, 110, .05);
    margin-bottom: 22px;
}

.tahunan-filter {
    padding: 22px;
}

.tahunan-filter form {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 15px;
}

.tahunan-filter-input {
    width: 260px;
    max-width: 100%;
}

.tahunan-filter-input label {
    display: block;
    color: #51414a;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 8px;
}

.tahunan-filter-input input {
    display: block;
    width: 100%;
    height: 43px;
    border: 1px solid #ead3de;
    border-radius: 9px;
    padding: 0 12px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.tahunan-filter-input input:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .1);
}

/* STATISTIK */

.tahunan-statistik {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    width: 100%;
    margin-bottom: 22px;
}

.tahunan-stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 19px;
    background: white;
    border: 1px solid #f3dce7;
    border-radius: 15px;
    min-width: 0;
}

.tahunan-stat-icon {
    width: 45px;
    height: 45px;
    flex: 0 0 45px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    font-size: 20px;
}

.tahunan-stat-icon.pink {
    color: #d95791;
    background: #fff0f6;
}

.tahunan-stat-icon.kuning {
    color: #bd861f;
    background: #fff7df;
}

.tahunan-stat-icon.hijau {
    color: #27875c;
    background: #e8f8ef;
}

.tahunan-stat-icon.merah {
    color: #cf4c5d;
    background: #fff0f0;
}

.tahunan-stat-card p {
    color: #8b7881;
    font-size: 12px;
    margin: 0 0 4px;
}

.tahunan-stat-card h3 {
    color: #493943;
    font-size: 23px;
    font-weight: 800;
    margin: 0;
}

/* TABEL */

.tahunan-data {
    overflow: hidden;
}

.tahunan-data-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 22px 24px;
    border-bottom: 1px solid #f4e6ec;
}

.tahunan-data-header h3 {
    color: #493943;
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 5px;
}

.tahunan-data-header p {
    color: #927f89;
    font-size: 13px;
    margin: 0;
}

.tahunan-jumlah {
    color: #c65380;
    background: #fff0f6;
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.tahunan-table-wrapper {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.tahunan-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    background: white;
}

.tahunan-table th {
    color: #765565;
    background: #fff7fa;
    padding: 15px 17px;
    font-size: 13px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.tahunan-table td {
    color: #5c4b54;
    padding: 15px 17px;
    font-size: 13px;
    border-bottom: 1px solid #f5eaf0;
}

.tahunan-table tbody tr:hover {
    background: #fffafd;
}

.tahunan-table .nama-siswa {
    color: #493943;
    font-weight: 700;
}

/* STATUS */

.tahunan-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.tahunan-status.disetujui {
    color: #218354;
    background: #e6f7ed;
}

.tahunan-status.ditolak {
    color: #c33f50;
    background: #ffebed;
}

.tahunan-status.menunggu {
    color: #a77819;
    background: #fff5d9;
}

.tahunan-kosong {
    text-align: center;
    padding: 35px !important;
    color: #9b8991 !important;
}

.tahunan-total {
    padding: 17px 24px;
    color: #88747e;
    font-size: 13px;
}

.tahunan-total strong {
    color: #c65380;
}

/* LAPTOP KECIL */

@media (min-width: 901px) and (max-width: 1200px) {
    .tahunan-statistik {
        gap: 10px;
    }

    .tahunan-stat-card {
        padding: 14px;
        gap: 9px;
    }

    .tahunan-stat-card p {
        font-size: 11px;
    }

    .tahunan-stat-card h3 {
        font-size: 21px;
    }
}

/* TABLET DAN HP */

@media (max-width: 900px) {
    .tahunan-statistik {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* HP KECIL */

@media (max-width: 520px) {
    .tahunan-header {
        align-items: flex-start;
    }

    .tahunan-header h2 {
        font-size: 21px;
    }

    .tahunan-header p {
        font-size: 12px;
    }

    .tahunan-btn-cetak {
        width: 100%;
    }

    .tahunan-filter {
        padding: 17px;
    }

    .tahunan-filter form {
        flex-direction: column;
        align-items: stretch;
    }

    .tahunan-filter-input {
        width: 100%;
    }

    .tahunan-btn-tampilkan {
        width: 100%;
    }

    .tahunan-statistik {
        gap: 9px;
    }

    .tahunan-stat-card {
        padding: 12px;
        gap: 9px;
    }

    .tahunan-stat-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        font-size: 16px;
    }

    .tahunan-stat-card p {
        font-size: 10px;
    }

    .tahunan-stat-card h3 {
        font-size: 19px;
    }

    .tahunan-data-header {
        padding: 17px;
    }

    .tahunan-data-header h3 {
        font-size: 16px;
    }

    .tahunan-data-header p {
        font-size: 11px;
    }

    .tahunan-total {
        padding: 15px 17px;
        font-size: 11px;
    }
}

/* CETAK */

.tahunan-cetak {
    display: none;
}

@page {
    size: A4 portrait;
    margin: 15mm;
}

@media print {
    body {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    body * {
        visibility: hidden !important;
    }

    .tahunan-cetak,
    .tahunan-cetak * {
        visibility: visible !important;
    }

    .izin-sidebar,
    .izin-layout-header,
    .izin-layout-footer,
    .izin-layout-main,
    .izin-layout-content,
    .tahunan-web,
    .izin-sidebar-overlay {
        display: none !important;
    }

    .tahunan-cetak {
        display: block !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        color: #000 !important;
        background: white !important;
        font-family: "Times New Roman", serif !important;
        font-size: 11pt !important;
    }

    .cetak-kop {
        text-align: center;
        line-height: 1.4;
    }

    .cetak-kop h2 {
        font-size: 17pt;
        font-weight: bold;
        margin: 0 0 4px;
    }

    .cetak-kop p {
        margin: 2px 0;
        font-size: 10pt;
    }

    .cetak-garis {
        border-top: 3px solid #000;
        border-bottom: 1px solid #000;
        height: 4px;
        margin: 12px 0 18px;
    }

    .cetak-judul {
        text-align: center;
        margin-bottom: 22px;
    }

    .cetak-judul h2 {
        font-size: 14pt;
        text-decoration: underline;
        margin: 0 0 5px;
    }

    .cetak-judul p {
        font-size: 10pt;
        margin: 0;
    }

    .cetak-periode {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .cetak-tabel {
        width: 100%;
        border-collapse: collapse;
        font-size: 10pt;
    }

    .cetak-tabel th,
    .cetak-tabel td {
        border: 1px solid #000;
        padding: 8px 6px;
        text-align: left;
    }

    .cetak-tabel th {
        text-align: center;
        font-weight: bold;
    }

    .cetak-tabel thead {
        display: table-header-group;
    }

    .cetak-tabel tr {
        page-break-inside: avoid;
    }

    .cetak-kosong {
        text-align: center !important;
        padding: 15px !important;
    }

    .cetak-ringkasan {
        margin-top: 18px;
        line-height: 1.5;
    }

    .cetak-ringkasan p {
        margin: 3px 0;
    }

    .cetak-ttd {
        width: 230px;
        margin: 35px 0 0 auto;
        text-align: center;
        line-height: 1.5;
    }

    .cetak-ttd p {
        margin: 3px 0;
    }

    .cetak-ruang-ttd {
        height: 65px;
    }
}
</style>

<div class="tahunan-web">

    <!-- JUDUL -->

    <div class="tahunan-header">
        <div>
            <h2>Laporan Tahunan</h2>
            <p>Laporan pengajuan izin berdasarkan tahun.</p>
        </div>

        <button
            type="button"
            class="tahunan-btn-cetak"
            onclick="window.print()"
        >
            <i class="bi bi-printer"></i>
            Cetak Laporan
        </button>
    </div>

    <!-- FILTER TAHUN -->

    <section class="tahunan-filter">
        <form action="<?= eTahunan($baseUrl) ?>/index.php" method="GET">

            <input
                type="hidden"
                name="halaman"
                value="laporantahunan"
            >

            <div class="tahunan-filter-input">
                <label for="tahun">Pilih Tahun</label>

                <input
                    type="number"
                    name="tahun"
                    id="tahun"
                    min="2000"
                    max="2100"
                    value="<?= $tahunLaporan; ?>"
                    required
                >
            </div>

            <button type="submit" class="tahunan-btn-tampilkan">
                Tampilkan Laporan
            </button>

        </form>
    </section>

    <!-- STATISTIK -->

    <section class="tahunan-statistik">

        <div class="tahunan-stat-card">
            <div class="tahunan-stat-icon pink">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <p>Total Pengajuan</p>
                <h3><?= $totalPengajuan; ?></h3>
            </div>
        </div>

        <div class="tahunan-stat-card">
            <div class="tahunan-stat-icon kuning">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <p>Menunggu</p>
                <h3><?= $totalMenunggu; ?></h3>
            </div>
        </div>

        <div class="tahunan-stat-card">
            <div class="tahunan-stat-icon hijau">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <p>Disetujui</p>
                <h3><?= $totalDisetujui; ?></h3>
            </div>
        </div>

        <div class="tahunan-stat-card">
            <div class="tahunan-stat-icon merah">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <p>Ditolak</p>
                <h3><?= $totalDitolak; ?></h3>
            </div>
        </div>

    </section>

    <!-- TABEL DATA -->

    <section class="tahunan-data">

        <div class="tahunan-data-header">
            <div>
                <h3>Data Pengajuan Izin</h3>
                <p>Periode Tahun: <?= $tahunLaporan; ?></p>
            </div>

            <span class="tahunan-jumlah">
                <?= $totalPengajuan; ?> Pengajuan
            </span>
        </div>

        <div class="tahunan-table-wrapper">

            <table class="tahunan-table">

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

                        <?php foreach ($daftarLaporan as $i => $laporan): ?>

                            <?php
                            $status = $laporan['status'] ?? 'Menunggu';

                            $kelasStatus = match ($status) {
                                'Disetujui' => 'disetujui',
                                'Ditolak' => 'ditolak',
                                default => 'menunggu'
                            };
                            ?>

                            <tr>
                                <td><?= $i + 1; ?></td>

                                <td class="nama-siswa">
                                    <?= eTahunan($laporan['namasiswa'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= eTahunan($laporan['tujuan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= eTahunan($laporan['waktukeluar'] ?? '-'); ?>
                                </td>

                                <td>
                                    <span class="tahunan-status <?= $kelasStatus; ?>">
                                        <?= eTahunan($status); ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="tahunan-kosong">
                                <i class="bi bi-inbox"></i>
                                <span>
                                    Tidak ada pengajuan pada tahun tersebut.
                                </span>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="tahunan-total">
            Jumlah data:
            <strong><?= $totalPengajuan; ?> pengajuan</strong>
        </div>

    </section>

</div>

<!-- BAGIAN KHUSUS CETAK -->

<section class="tahunan-cetak">

    <div class="cetak-kop">
        <h2>SMKN 1 KARANG BARU</h2>
        <p>PUSAT PELAYANAN INFORMASI IZIN KELUAR KELAS</p>
        <p>Karang Baru</p>
    </div>

    <div class="cetak-garis"></div>

    <div class="cetak-judul">
        <h2>LAPORAN TAHUNAN</h2>
        <p>DATA PENGAJUAN IZIN KELUAR KELAS</p>
    </div>

    <div class="cetak-periode">
        <span>Periode Tahun</span>
        <strong>: <?= $tahunLaporan; ?></strong>
    </div>

    <table class="cetak-tabel">

        <thead>
            <tr>
                <th width="7%">No.</th>
                <th width="27%">Nama Siswa</th>
                <th width="20%">Tujuan</th>
                <th width="29%">Waktu Keluar</th>
                <th width="17%">Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($daftarLaporan)): ?>

                <?php foreach ($daftarLaporan as $i => $laporan): ?>

                    <tr>
                        <td><?= $i + 1; ?></td>

                        <td>
                            <?= eTahunan($laporan['namasiswa'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= eTahunan($laporan['tujuan'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= eTahunan($laporan['waktukeluar'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= eTahunan($laporan['status'] ?? 'Menunggu'); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" class="cetak-kosong">
                        Tidak ada pengajuan pada tahun tersebut.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <div class="cetak-ringkasan">
        <p>
            Jumlah Pengajuan:
            <strong><?= $totalPengajuan; ?> pengajuan</strong>
        </p>

        <p>
            Menunggu:
            <strong><?= $totalMenunggu; ?></strong>
        </p>

        <p>
            Disetujui:
            <strong><?= $totalDisetujui; ?></strong>
        </p>

        <p>
            Ditolak:
            <strong><?= $totalDitolak; ?></strong>
        </p>
    </div>

    <div class="cetak-ttd">
        <p>Karang Baru, <?= $tanggalCetak; ?></p>
        <p>Mengetahui,</p>
        <p>Petugas Administrasi</p>

        <div class="cetak-ruang-ttd"></div>

        <strong>(........................................)</strong>
    </div>

</section>
