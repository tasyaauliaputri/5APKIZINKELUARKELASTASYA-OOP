
<?php

$daftarSiswa = isset($daftarSiswa) && is_array($daftarSiswa)
    ? $daftarSiswa
    : [];

$cari = trim($_GET['cari'] ?? '');

$baseUrl = defined('BASE_URL')
    ? rtrim(BASE_URL, '/')
    : '';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

/*
|--------------------------------------------------------------------------
| FILTER PENCARIAN
|--------------------------------------------------------------------------
*/

if ($cari !== '') {
    $daftarSiswa = array_filter(
        $daftarSiswa,
        function ($siswa) use ($cari) {
            $kataCari = strtolower($cari);

            $nama = strtolower($siswa['nama'] ?? '');
            $username = strtolower($siswa['username'] ?? '');
            $kelas = strtolower($siswa['namakelas'] ?? '');
            $id = strtolower((string) ($siswa['idsiswa'] ?? ''));

            return
                strpos($nama, $kataCari) !== false ||
                strpos($username, $kataCari) !== false ||
                strpos($kelas, $kataCari) !== false ||
                strpos($id, $kataCari) !== false;
        }
    );
}

?>

<style>
    .siswa-container {
        width: 100%;
        padding: 25px 0;
    }

    .siswa-card {
        width: 100%;
        padding: 25px;
        background: #ffffff;
        border: 1px solid #f0dce6;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(180, 80, 120, .06);
    }

    .siswa-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .siswa-header h2 {
        margin: 0 0 6px;
        color: #c4477f;
        font-size: 23px;
        font-weight: 700;
    }

    .siswa-header p {
        margin: 0;
        color: #806b78;
        font-size: 13px;
    }

    .btn-tambah-siswa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 17px;
        border: none;
        border-radius: 9px;
        background: #d95791;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-tambah-siswa:hover {
        background: #bd4278;
        color: #ffffff;
    }

    .siswa-search {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .siswa-search input {
        flex: 1;
        min-width: 180px;
        height: 42px;
        padding: 10px 13px;
        border: 1px solid #ead5df;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
    }

    .siswa-search input:focus {
        border-color: #d95791;
        box-shadow: 0 0 0 3px rgba(217, 87, 145, .10);
    }

    .btn-cari {
        height: 42px;
        padding: 0 18px;
        border: none;
        border-radius: 9px;
        background: #d95791;
        color: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 16px;
        border: 1px solid #ead5df;
        border-radius: 9px;
        color: #75445a;
        background: #ffffff;
        font-size: 12px;
        text-decoration: none;
    }

    .siswa-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #f0dce6;
        border-radius: 12px;
    }

    .siswa-table {
        width: 100%;
        min-width: 850px;
        margin: 0;
        border-collapse: collapse;
        background: #ffffff;
    }

    .siswa-table thead {
        background: #fce4ef;
    }

    .siswa-table th {
        padding: 15px 13px;
        color: #a92f68;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
        border-bottom: 1px solid #f0dce6;
    }

    .siswa-table td {
        padding: 14px 13px;
        color: #594653;
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #f5e8ee;
    }

    .siswa-table tbody tr:last-child td {
        border-bottom: none;
    }

    .siswa-table tbody tr:hover {
        background: #fff8fb;
    }

    .siswa-table .nama-siswa {
        text-align: left;
        font-weight: 600;
        color: #49333f;
    }

    .aksi-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }

    .btn-aksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-lihat {
        color: #ffffff;
        background: #d95791;
    }

    .btn-lihat:hover {
        color: #ffffff;
        background: #bd4278;
    }

    .btn-edit {
        color: #c4477f;
        background: #fce4ef;
    }

    .btn-edit:hover {
        color: #a92f68;
        background: #f8d2e2;
    }

    .form-hapus {
        display: inline;
        margin: 0;
    }

    .btn-hapus {
        color: #ffffff;
        background: #dc5b72;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .btn-hapus:hover {
        color: #ffffff;
        background: #bd354f;
    }

    .siswa-empty {
        padding: 30px 15px !important;
        color: #927b88 !important;
        text-align: center !important;
    }

    .siswa-total {
        margin-top: 15px;
        color: #927b88;
        font-size: 11px;
    }

    @media (max-width: 768px) {
        .siswa-container {
            padding: 18px 0;
        }

        .siswa-card {
            padding: 17px 12px;
            border-radius: 13px;
        }

        .siswa-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .siswa-header h2 {
            font-size: 20px;
        }

        .btn-tambah-siswa {
            width: 100%;
        }

        .siswa-search {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .siswa-search input {
            grid-column: 1 / -1;
            width: 100%;
        }

        .btn-cari,
        .btn-reset {
            width: 100%;
        }
    }
</style>

<div class="siswa-container">

    <div class="siswa-card">

        <!-- JUDUL DAN TOMBOL TAMBAH -->

        <div class="siswa-header">

            <div>
                <h2>Data Siswa</h2>

                <p>
                    Kelola dan lihat seluruh data siswa IzinLink.
                </p>
            </div>

            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=tambahsiswa"
                class="btn-tambah-siswa"
            >
                <i class="bi bi-plus-circle"></i>
                Tambah Siswa
            </a>

        </div>

        <!-- PENCARIAN -->

        <form
            action="<?= $e($baseUrl); ?>/index.php"
            method="GET"
            class="siswa-search"
        >

            <input
                type="hidden"
                name="halaman"
                value="siswa"
            >

            <input
                type="text"
                name="cari"
                placeholder="Cari nama, username, ID, atau kelas..."
                value="<?= $e($cari); ?>"
            >

            <button type="submit" class="btn-cari">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=siswa"
                class="btn-reset"
            >
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>

        </form>

        <!-- TABEL DATA SISWA -->

        <div class="siswa-table-wrapper">

            <table class="siswa-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Siswa</th>
                        <th>Nama Siswa</th>
                        <th>Username</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarSiswa)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($daftarSiswa as $siswa): ?>

                            <?php
                            $idsiswa = (int) ($siswa['idsiswa'] ?? 0);

                            $nama = trim($siswa['nama'] ?? '');
                            $username = trim($siswa['username'] ?? '');
                            $namakelas = trim($siswa['namakelas'] ?? '');
                            ?>

                            <tr>

                                <td>
                                    <?= $no++; ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= $idsiswa; ?>
                                    </strong>
                                </td>

                                <td class="nama-siswa">
                                    <?= $e(
                                        $nama !== ''
                                            ? $nama
                                            : 'Akun tidak tersedia'
                                    ); ?>
                                </td>

                                <td>
                                    <?= $e(
                                        $username !== ''
                                            ? $username
                                            : '-'
                                    ); ?>
                                </td>

                                <td>
                                    <?= $e(
                                        $namakelas !== ''
                                            ? $namakelas
                                            : '-'
                                    ); ?>
                                </td>

                                <td>

                                    <div class="aksi-wrapper">

                                        <!-- LIHAT -->

                                        <a
                                            href="<?= $e($baseUrl); ?>/index.php?halaman=lihatsiswa&id=<?= $idsiswa; ?>"
                                            class="btn-aksi btn-lihat"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Lihat
                                        </a>

                                        <!-- EDIT -->

                                        <a
                                            href="<?= $e($baseUrl); ?>/index.php?halaman=editsiswa&id=<?= $idsiswa; ?>"
                                            class="btn-aksi btn-edit"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <!-- HAPUS -->

                                        <form
                                            action="<?= $e($baseUrl); ?>/index.php?halaman=hapussiswa"
                                            method="POST"
                                            class="form-hapus"
                                            onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="idsiswa"
                                                value="<?= $idsiswa; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-aksi btn-hapus"
                                            >
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="siswa-empty">

                                <i class="bi bi-inbox"></i>
                                <br>

                                <?= $cari !== ''
                                    ? 'Data siswa tidak ditemukan.'
                                    : 'Belum ada data siswa.'; ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- JUMLAH DATA -->

        <div class="siswa-total">
            Jumlah data siswa:
            <strong><?= count($daftarSiswa); ?></strong>
        </div>

    </div>

</div>
