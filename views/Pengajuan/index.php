
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$daftarPengajuan = isset($daftarPengajuan) && is_array($daftarPengajuan)
    ? $daftarPengajuan
    : [];

$cari = trim((string) ($_GET['cari'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$pengajuanTampil = array_filter(
    $daftarPengajuan,
    static function ($item) use ($cari, $statusFilter): bool {
        $namaSiswa = (string) ($item['namasiswa'] ?? $item['nama_siswa'] ?? '');
        $namaGuru = (string) ($item['namaguru'] ?? $item['nama_guru'] ?? '');
        $tujuan = (string) ($item['tujuan'] ?? '');
        $alasan = (string) ($item['alasan'] ?? '');
        $status = (string) ($item['status'] ?? '');

        $gabungan = strtolower(
            $namaSiswa . ' ' . $namaGuru . ' ' . $tujuan . ' ' . $alasan
        );

        $sesuaiCari = $cari === '' ||
            strpos($gabungan, strtolower($cari)) !== false;

        $sesuaiStatus = $statusFilter === '' ||
            strtolower(trim($status)) === strtolower(trim($statusFilter));

        return $sesuaiCari && $sesuaiStatus;
    }
);

$pengajuanTampil = array_values($pengajuanTampil);

?>

<style>
.pengajuan-page,
.pengajuan-page * {
    box-sizing: border-box;
}

.pengajuan-page {
    width: 100%;
    min-width: 0;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.pengajuan-header {
    margin: 0 0 23px;
}

.pengajuan-title {
    margin: 0;
    color: #49333f;
    font-size: 25px;
    font-weight: 800;
}

.pengajuan-description {
    margin: 7px 0 0;
    color: #806b78;
    font-size: 13px;
    line-height: 1.7;
}

.pengajuan-card {
    width: 100%;
    min-width: 0;
    margin-bottom: 20px;
    padding: 24px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(169, 47, 104, .06);
}

.pengajuan-card-header {
    margin-bottom: 20px;
}

.pengajuan-card-header h3 {
    margin: 0;
    color: #49333f;
    font-size: 16px;
    font-weight: 700;
}

.pengajuan-card-header i {
    margin-right: 7px;
    color: #c4477f;
}

.pengajuan-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1.5fr) minmax(170px, 1fr) auto;
    align-items: end;
    gap: 14px;
    width: 100%;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}

.filter-group label {
    color: #49333f;
    font-size: 12px;
    font-weight: 600;
}

.filter-control {
    width: 100%;
    height: 45px;
    padding: 0 13px;
    border: 1px solid #ead9e2;
    border-radius: 9px;
    outline: none;
    background: #fffafd;
    color: #49333f;
    font-family: inherit;
    font-size: 12px;
}

.filter-control:focus {
    border-color: #c4477f;
    box-shadow: 0 0 0 3px rgba(196, 71, 127, .09);
}

.filter-actions {
    display: flex;
    gap: 9px;
}

.btn-cari,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 95px;
    height: 45px;
    padding: 0 15px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.btn-cari {
    border: none;
    background: #c4477f;
    color: white;
}

.btn-cari:hover {
    background: #a92f68;
}

.btn-reset {
    border: 1px solid #ead9e2;
    background: white;
    color: #806b78;
}

.btn-reset:hover {
    background: #fff1f7;
    color: #a92f68;
}

.pengajuan-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.pengajuan-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.pengajuan-table th {
    padding: 14px 12px;
    background: #fff1f7;
    color: #80536a;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.pengajuan-table th:first-child {
    border-radius: 8px 0 0 8px;
}

.pengajuan-table th:last-child {
    border-radius: 0 8px 8px 0;
}

.pengajuan-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #f2e4eb;
    color: #65515e;
    font-size: 12px;
    vertical-align: middle;
}

.pengajuan-table td strong {
    color: #49333f;
    font-weight: 600;
}

.pengajuan-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

.status-menunggu {
    background: #fff3d9;
    color: #98620d;
}

.status-disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.status-ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

.pengajuan-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    min-height: 33px;
    padding: 0 12px;
    border-radius: 8px;
    background: #fce4ef;
    color: #a92f68;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.btn-detail:hover {
    background: #f7d2e2;
    color: #922454;
}

.pengajuan-empty {
    padding: 35px 15px !important;
    color: #806b78 !important;
    text-align: center;
}

.pengajuan-info {
    margin-top: 15px;
    padding-top: 13px;
    border-top: 1px solid #f2e4eb;
    color: #806b78;
    font-size: 12px;
}

@media (max-width: 1100px) {
    .pengajuan-filter {
        grid-template-columns: 1fr 1fr;
    }

    .filter-actions {
        grid-column: 1 / -1;
    }
}

@media (max-width: 768px) {
    .pengajuan-title {
        font-size: 21px;
    }

    .pengajuan-card {
        padding: 18px;
    }

    .pengajuan-filter {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-column: auto;
    }

    .btn-cari,
    .btn-reset {
        width: 100%;
    }

    .pengajuan-table-wrapper {
        overflow: visible;
    }

    .pengajuan-table,
    .pengajuan-table tbody {
        display: block;
        width: 100%;
    }

    .pengajuan-table thead {
        display: none;
    }

    .pengajuan-table tbody tr {
        display: block;
        width: 100%;
        margin-bottom: 13px;
        padding: 12px;
        border: 1px solid #f0dce6;
        border-radius: 12px;
        background: #fffafd;
    }

    .pengajuan-table td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 35px;
        padding: 9px 2px;
        border-bottom: 1px solid #f3e5ec;
        text-align: right;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .pengajuan-table td::before {
        content: attr(data-label);
        flex: 0 0 100px;
        color: #806b78;
        text-align: left;
        font-size: 10px;
        font-weight: 600;
    }

    .pengajuan-table td:last-child {
        border-bottom: 0;
    }

    .pengajuan-table td.pengajuan-empty {
        display: block;
        text-align: center;
    }

    .pengajuan-table td.pengajuan-empty::before {
        display: none;
    }

    .pengajuan-actions {
        justify-content: flex-end;
    }
}

@media (max-width: 420px) {
    .pengajuan-card {
        padding: 14px;
    }

    .pengajuan-table td::before {
        flex-basis: 85px;
    }
}
</style>

<section class="pengajuan-page">

    <div class="pengajuan-header">
        <h1 class="pengajuan-title">Data Pengajuan Izin</h1>
        <p class="pengajuan-description">
            Kelola dan pantau seluruh pengajuan izin siswa.
        </p>
    </div>

    <!-- PENCARIAN -->
    <section class="pengajuan-card">

        <div class="pengajuan-card-header">
            <h3>
                <i class="bi bi-search"></i>
                Cari Pengajuan
            </h3>
        </div>

        <form
            action="<?= $e($baseUrl . '/index.php'); ?>"
            method="GET"
            class="pengajuan-filter"
        >

            <input type="hidden" name="halaman" value="pengajuan">

            <div class="filter-group">
                <label for="cariPengajuan">Cari Pengajuan</label>
                <input
                    type="text"
                    id="cariPengajuan"
                    name="cari"
                    class="filter-control"
                    placeholder="Cari nama siswa, guru, atau tujuan..."
                    value="<?= $e($cari); ?>"
                >
            </div>

            <div class="filter-group">
                <label for="statusPengajuan">Status Pengajuan</label>
                <select
                    name="status"
                    id="statusPengajuan"
                    class="filter-control"
                >
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?= $statusFilter === 'Menunggu' ? 'selected' : ''; ?>>
                        Menunggu
                    </option>
                    <option value="Disetujui" <?= $statusFilter === 'Disetujui' ? 'selected' : ''; ?>>
                        Disetujui
                    </option>
                    <option value="Ditolak" <?= $statusFilter === 'Ditolak' ? 'selected' : ''; ?>>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-cari">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a
                    href="<?= $e($baseUrl . '/index.php?halaman=pengajuan'); ?>"
                    class="btn-reset"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            </div>

        </form>
    </section>

    <!-- TABEL PENGAJUAN -->
    <section class="pengajuan-card">

        <div class="pengajuan-card-header">
            <h3>
                <i class="bi bi-file-earmark-text"></i>
                Daftar Pengajuan Izin
            </h3>
        </div>

        <div class="pengajuan-table-wrapper">

            <table class="pengajuan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Guru</th>
                        <th>Tujuan</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($pengajuanTampil)): ?>

                    <?php foreach ($pengajuanTampil as $index => $item): ?>

                        <?php
                        $id = (int) ($item['idpengajuan'] ?? 0);

                        $namaSiswa = $item['namasiswa'] ?? $item['nama_siswa'] ?? '-';
                        $namaGuru = $item['namaguru'] ?? $item['nama_guru'] ?? '-';
                        $tujuan = $item['tujuan'] ?? '-';
                        $waktuKeluar = $item['waktukeluar'] ?? '-';

                        if (
                            $waktuKeluar !== '-' &&
                            strtotime((string) $waktuKeluar) !== false
                        ) {
                            $waktuKeluar = date(
                                'd-m-Y H:i',
                                strtotime((string) $waktuKeluar)
                            );
                        }

                        $statusAsli = strtolower(
                            trim((string) ($item['status'] ?? 'Menunggu'))
                        );

                        if ($statusAsli === 'disetujui') {
                            $labelStatus = 'Disetujui';
                            $classStatus = 'status-disetujui';
                        } elseif ($statusAsli === 'ditolak') {
                            $labelStatus = 'Ditolak';
                            $classStatus = 'status-ditolak';
                        } else {
                            $labelStatus = 'Menunggu';
                            $classStatus = 'status-menunggu';
                        }
                        ?>

                        <tr>
                            <td data-label="Nomor">
                                <?= $e($index + 1); ?>
                            </td>

                            <td data-label="Nama Siswa">
                                <strong><?= $e($namaSiswa); ?></strong>
                            </td>

                            <td data-label="Guru">
                                <?= $e($namaGuru); ?>
                            </td>

                            <td data-label="Tujuan">
                                <?= $e($tujuan); ?>
                            </td>

                            <td data-label="Waktu Keluar">
                                <?= $e($waktuKeluar); ?>
                            </td>

                            <td data-label="Status">
                                <span class="pengajuan-status <?= $e($classStatus); ?>">
                                    <?= $e($labelStatus); ?>
                                </span>
                            </td>

                            <td data-label="Aksi">
                                <div class="pengajuan-actions">
                                    <?php if ($id > 0): ?>
                                        <a
                                            href="<?= $e($baseUrl . '/index.php?halaman=lihatpengajuan&id=' . $id); ?>"
                                            class="btn-detail"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Lihat
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="pengajuan-empty">
                            <i class="bi bi-inbox" style="font-size:28px;"></i>
                            <br>
                            Tidak ada data pengajuan izin.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <div class="pengajuan-info">
            Menampilkan <?= count($pengajuanTampil); ?> data pengajuan.
        </div>

    </section>

</section>
