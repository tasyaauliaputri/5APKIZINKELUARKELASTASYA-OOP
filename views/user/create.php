
<?php

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

?>

<style>
.tambah-user-page {
    width: 100%;
    min-width: 0;
    padding-bottom: 25px;
    color: #49333f;
}

.tambah-user-heading {
    margin-bottom: 22px;
}

.tambah-user-heading h2 {
    margin: 0 0 7px;
    color: #49333f;
    font-size: 25px;
    font-weight: 800;
}

.tambah-user-heading p {
    margin: 0;
    color: #806b78;
    font-size: 13px;
    font-weight: 500;
}

.tambah-user-card {
    width: 100%;
    max-width: 850px;
    padding: 28px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 17px;
    box-shadow: 0 5px 20px rgba(169, 47, 104, 0.07);
}

.tambah-user-card h3 {
    margin: 0 0 22px;
    color: #a92f68;
    font-size: 18px;
    font-weight: 800;
}

.tambah-user-form-group {
    margin-bottom: 20px;
}

.tambah-user-form-group label {
    display: block;
    margin-bottom: 8px;
    color: #49333f;
    font-size: 13px;
    font-weight: 700;
}

.tambah-user-form-group input,
.tambah-user-form-group select {
    display: block;
    width: 100%;
    min-height: 46px;
    padding: 11px 14px;
    color: #49333f;
    background: #fffafd;
    border: 1px solid #f0dce6;
    border-radius: 9px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.tambah-user-form-group input:focus,
.tambah-user-form-group select:focus {
    border-color: #c4477f;
    box-shadow: 0 0 0 3px rgba(196, 71, 127, 0.10);
}

.tambah-user-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 11px;
    margin-top: 25px;
}

.tambah-user-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    min-height: 43px;
    padding: 10px 20px;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.tambah-user-btn-simpan {
    color: #fff;
    background: #c4477f;
}

.tambah-user-btn-simpan:hover {
    color: #fff;
    background: #a92f68;
}

.tambah-user-btn-kembali {
    color: #a92f68;
    background: #fce4ef;
}

.tambah-user-btn-kembali:hover {
    color: #a92f68;
    background: #f8d4e5;
}

.tambah-user-footer {
    margin-top: 25px;
    color: #806b78;
    font-size: 11px;
    font-weight: 500;
    text-align: center;
}

@media (max-width: 576px) {
    .tambah-user-heading h2 {
        font-size: 21px;
    }

    .tambah-user-card {
        padding: 20px 15px;
    }

    .tambah-user-actions {
        flex-direction: column;
    }

    .tambah-user-btn {
        width: 100%;
    }
}
</style>

<section class="tambah-user-page">

    <div class="tambah-user-heading">
        <h2>Tambah Pengguna</h2>
        <p>Buat akun pengguna baru IzinLink.</p>
    </div>

    <div class="tambah-user-card">

        <h3>Formulir Pengguna Baru</h3>

        <form
            action="<?= $e(BASE_URL) ?>/index.php?halaman=simpanuser"
            method="POST"
        >

            <?php if (isset($_SESSION['csrf_token'])): ?>
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $e($_SESSION['csrf_token']) ?>"
                >
            <?php endif; ?>

            <div class="tambah-user-form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="tambah-user-form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="tambah-user-form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    minlength="6"
                    required
                >
            </div>

            <div class="tambah-user-form-group">
                <label for="role">Role Pengguna</label>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>

            <div class="tambah-user-actions">

                <button
                    type="submit"
                    class="tambah-user-btn tambah-user-btn-simpan"
                >
                    <i class="bi bi-save"></i>
                    Simpan Pengguna
                </button>

                <a
                    href="<?= $e(BASE_URL) ?>/index.php?halaman=user"
                    class="tambah-user-btn tambah-user-btn-kembali"
                >
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

            </div>

        </form>

    </div>

    <div class="tambah-user-footer">
        © <?= date('Y') ?> IzinLink - Sistem Informasi Izin Keluar Kelas
    </div>

</section>
