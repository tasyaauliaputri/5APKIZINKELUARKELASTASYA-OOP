<?php

$daftarUser = isset($daftarUser) && is_array($daftarUser)
    ? $daftarUser
    : [];

$cari = trim($_GET['cari'] ?? '');
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

/*
|--------------------------------------------------------------------------
| PENCARIAN DATA PENGGUNA
|--------------------------------------------------------------------------
*/

if ($cari !== '') {
    $kataKunci = strtolower($cari);

    $daftarUser = array_filter($daftarUser, static function ($user) use ($kataKunci) {
        return
            strpos(strtolower((string) ($user['nama'] ?? '')), $kataKunci) !== false ||
            strpos(strtolower((string) ($user['username'] ?? '')), $kataKunci) !== false ||
            strpos(strtolower((string) ($user['role'] ?? '')), $kataKunci) !== false ||
            strpos(strtolower((string) ($user['nohp'] ?? '')), $kataKunci) !== false;
    });

    $daftarUser = array_values($daftarUser);
}

$totalUser = count($daftarUser);
$pesan = $_GET['pesan'] ?? '';

?>

<style>
.user-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    color: #49333f;
    font-family: 'Poppins', sans-serif;
}

.user-page *,
.user-page *::before,
.user-page *::after {
    box-sizing: border-box;
}

.user-page a {
    text-decoration: none;
}

/* JUDUL */

.user-page .page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.user-page .page-heading h1 {
    margin: 0;
    color: #49333f;
    font-size: 25px;
    font-weight: 800;
}

.user-page .page-heading p {
    margin: 6px 0 0;
    color: #806b78;
    font-size: 12px;
}

/* KARTU */

.user-page .user-card {
    width: 100%;
    min-width: 0;
    padding: 24px;
    background: #ffffff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, .06);
}

.user-page .user-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.user-page .user-title {
    margin: 0;
    color: #b94375;
    font-size: 19px;
    font-weight: 800;
}

.user-page .user-description {
    margin-top: 7px;
    color: #806b78;
    font-size: 12px;
}

/* TOMBOL */

.user-page .btn-pink {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    padding: 11px 16px;
    border: none;
    border-radius: 10px;
    background: #d95791;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s;
}

.user-page .btn-pink:hover {
    background: #bd4278;
    color: #ffffff;
}

.user-page .btn-reset {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    border: 1px solid #ead3de;
    border-radius: 10px;
    background: #ffffff;
    color: #795b69;
    font-size: 12px;
    font-weight: 700;
}

/* PENCARIAN */

.user-page .user-search-form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.user-page .user-search-input {
    flex: 1;
    min-width: 0;
    height: 43px;
    padding: 10px 14px;
    border: 1px solid #ead3de;
    border-radius: 10px;
    background: #ffffff;
    color: #49333f;
    font-family: inherit;
    font-size: 12px;
    outline: none;
}

.user-page .user-search-input:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .12);
}

/* TABEL */

.user-page .user-table-wrapper {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    border: 1px solid #f0dce5;
    border-radius: 12px;
    -webkit-overflow-scrolling: touch;
}

.user-page .user-table-wrapper::-webkit-scrollbar {
    height: 7px;
}

.user-page .user-table-wrapper::-webkit-scrollbar-thumb {
    background: #e8a6c3;
    border-radius: 20px;
}

.user-page .user-table {
    width: 100%;
    min-width: 850px;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
}

.user-page .user-table thead th {
    padding: 15px 13px;
    background: #fff0f6;
    color: #96365f;
    border-bottom: 1px solid #f0dce5;
    text-align: left;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.user-page .user-table tbody td {
    padding: 14px 13px;
    color: #493641;
    border-bottom: 1px solid #f4e9ef;
    font-size: 11px;
    vertical-align: middle;
}

.user-page .user-table tbody tr:last-child td {
    border-bottom: none;
}

.user-page .user-table tbody tr:hover {
    background: #fff9fc;
}

.user-page .user-table th:first-child,
.user-page .user-table td:first-child {
    width: 60px;
    text-align: center;
}

/* ROLE */

.user-page .role-label {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 75px;
    padding: 7px 12px;
    border-radius: 30px;
    background: #fce4ef;
    color: #a63f6b;
    font-size: 10px;
    font-weight: 700;
}

/* AKSI */

.user-page .user-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: nowrap;
    gap: 5px;
    white-space: nowrap;
}

.user-page .btn-action {
    display: inline-flex;
    flex: 0 0 auto;
    justify-content: center;
    align-items: center;
    gap: 4px;
    padding: 8px 9px;
    border: none;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.user-page .btn-lihat {
    background: #dceefb;
    color: #28648b;
}

.user-page .btn-edit {
    background: #fff0d5;
    color: #95631c;
}

.user-page .btn-hapus {
    background: #ffe5e9;
    color: #c0395b;
}

.user-page .form-hapus {
    display: inline-flex;
    flex: 0 0 auto;
    margin: 0;
    padding: 0;
}

/* PESAN */

.user-page .alert-user {
    padding: 13px 16px;
    margin-bottom: 18px;
    border: 1px solid #f1d5e1;
    border-radius: 10px;
    background: #fff0f6;
    color: #96365f;
    font-size: 12px;
    font-weight: 700;
}

.user-page .empty-user {
    padding: 40px 20px !important;
    text-align: center;
    color: #8b7580 !important;
}

.user-page .empty-user i {
    display: block;
    margin-bottom: 10px;
    color: #d28eae;
    font-size: 32px;
}

/* FOOTER KARTU */

.user-page .user-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 20px;
    padding: 17px 3px 0;
    border-top: 1px solid #f0dfe7;
    color: #806b78;
    font-size: 10px;
}

.user-page .user-footer strong {
    color: #a9436e;
}

/* TABLET DAN HP */

@media (max-width: 768px) {
    .user-page .page-heading h1 {
        font-size: 21px;
    }

    .user-page .user-card {
        padding: 16px;
    }

    .user-page .user-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .user-page .user-search-form {
        flex-wrap: wrap;
    }

    .user-page .user-search-input {
        flex-basis: 100%;
    }

    .user-page .user-footer {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .user-page .page-heading h1 {
        font-size: 19px;
    }

    .user-page .user-card {
        padding: 13px;
    }

    .user-page .user-title {
        font-size: 17px;
    }

    .user-page .user-description {
        font-size: 11px;
    }

    .user-page .btn-pink {
        padding: 10px 12px;
        font-size: 11px;
    }
}
</style>

<div class="user-page">

    <!-- JUDUL HALAMAN -->

    <div class="page-heading">
        <div>
            <h1>Data Pengguna</h1>
            <p>Kelola akun pengguna IzinLink.</p>
        </div>
    </div>

    <!-- PESAN -->

    <?php if ($pesan !== ''): ?>

        <?php
        $pesanTampil = [
            'tambahberhasil' => 'Data pengguna berhasil ditambahkan.',
            'editberhasil' => 'Data pengguna berhasil diperbarui.',
            'hapusberhasil' => 'Data pengguna berhasil dihapus.',
            'tidakditemukan' => 'Data pengguna tidak ditemukan.',
            'akunsendiri' => 'Akun yang sedang digunakan tidak dapat dihapus.',
            'terhubungsiswa' => 'Pengguna tidak dapat dihapus karena masih terhubung dengan data siswa.',
            'gagal' => 'Data pengguna gagal dihapus atau proses tidak dapat dilakukan.'
        ];
        ?>

        <div class="alert-user">
            <?= $e($pesanTampil[$pesan] ?? 'Informasi: ' . $pesan); ?>
        </div>

    <?php endif; ?>

    <!-- KARTU DATA PENGGUNA -->

    <section class="user-card">

        <div class="user-header">

            <div>
                <h2 class="user-title">Daftar Pengguna</h2>

                <div class="user-description">
                    <?= $totalUser; ?> akun pengguna terdaftar.
                </div>
            </div>

            <a
                href="<?= $e($baseUrl); ?>/index.php?halaman=tambahuser"
                class="btn-pink"
            >
                <i class="bi bi-person-plus-fill"></i>
                Tambah Pengguna
            </a>

        </div>

        <!-- PENCARIAN -->

        <form
            action="<?= $e($baseUrl); ?>/index.php"
            method="GET"
            class="user-search-form"
        >

            <input type="hidden" name="halaman" value="user">

            <input
                type="text"
                name="cari"
                class="user-search-input"
                placeholder="Cari nama, username, role, atau nomor HP..."
                value="<?= $e($cari); ?>"
            >

            <button type="submit" class="btn-pink">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <?php if ($cari !== ''): ?>

                <a
                    href="<?= $e($baseUrl); ?>/index.php?halaman=user"
                    class="btn-reset"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>

            <?php endif; ?>

        </form>

        <!-- TABEL -->

        <div class="user-table-wrapper">

            <table class="user-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pengguna</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Nomor HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarUser)): ?>

                        <?php foreach ($daftarUser as $index => $user): ?>

                            <?php
                            $iduser = (int) ($user['iduser'] ?? 0);
                            $nama = $user['nama'] ?? '-';
                            $username = $user['username'] ?? '-';
                            $role = strtolower(trim($user['role'] ?? '-'));
                            $nohp = $user['nohp'] ?? '-';
                            ?>

                            <tr>

                                <td><?= $index + 1; ?></td>

                                <td>#<?= $iduser; ?></td>

                                <td>
                                    <strong><?= $e($nama); ?></strong>
                                </td>

                                <td><?= $e($username); ?></td>

                                <td>
                                    <span class="role-label">
                                        <?= $e(ucfirst($role)); ?>
                                    </span>
                                </td>

                                <td><?= $e($nohp); ?></td>

                                <td>
                                    <div class="user-actions">

                                        <a
                                            href="<?= $e($baseUrl); ?>/index.php?halaman=lihatuser&id=<?= $iduser; ?>"
                                            class="btn-action btn-lihat"
                                            title="Lihat pengguna"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                            Lihat
                                        </a>

                                        <a
                                            href="<?= $e($baseUrl); ?>/index.php?halaman=edituser&id=<?= $iduser; ?>"
                                            class="btn-action btn-edit"
                                            title="Edit pengguna"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="<?= $e($baseUrl); ?>/index.php?halaman=hapususer&id=<?= $iduser; ?>"
                                            method="POST"
                                            class="form-hapus"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengguna ini?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="iduser"
                                                value="<?= $iduser; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-action btn-hapus"
                                                title="Hapus pengguna"
                                            >
                                                <i class="bi bi-trash-fill"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-user">

                                <i class="bi bi-person-x"></i>

                                <?php if ($cari !== ''): ?>

                                    Data pengguna dengan kata kunci
                                    "<?= $e($cari); ?>" tidak ditemukan.

                                <?php else: ?>

                                    Belum ada data pengguna yang dapat ditampilkan.

                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- INFORMASI JUMLAH DATA -->

        <div class="user-footer">

            <span>
                Menampilkan <strong><?= $totalUser; ?></strong> pengguna.
            </span>

            <span>
                <strong>IzinLink</strong>
                &copy; <?= date('Y'); ?>
                Sistem Informasi Izin Keluar Kelas
            </span>

        </div>

    </section>

</div>
