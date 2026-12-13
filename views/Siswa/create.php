<?php

$daftarKelas = isset($daftarKelas) && is_array($daftarKelas)
    ? $daftarKelas
    : [];

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$pesan = $_GET['pesan'] ?? '';

?>

<style>
    .tambah-siswa {
        width: 100%;
        max-width: 850px;
        margin: 25px auto;
    }

    .tambah-siswa-header {
        margin-bottom: 22px;
    }

    .tambah-siswa-header h2 {
        margin: 0 0 8px;
        color: #49333f;
        font-size: 25px;
        font-weight: 700;
    }

    .tambah-siswa-header p {
        margin: 0;
        color: #81717a;
        font-size: 14px;
    }

    .tambah-siswa-card {
        padding: 26px;
        background: #fff;
        border: 1px solid #f1dce5;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(120, 65, 90, .05);
    }

    .tambah-siswa-card h3 {
        margin: 0 0 20px;
        padding-bottom: 15px;
        color: #c65380;
        font-size: 18px;
        border-bottom: 1px solid #f2e3e9;
    }

    .info-siswa {
        margin-bottom: 22px;
        padding: 13px 15px;
        color: #98516e;
        background: #fff5f9;
        border: 1px solid #f7dce8;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.7;
    }

    .form-siswa-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 18px;
    }

    .form-siswa-group {
        min-width: 0;
        margin-bottom: 19px;
    }

    .form-siswa-group.full {
        grid-column: 1 / -1;
    }

    .form-siswa-group label {
        display: block;
        margin-bottom: 8px;
        color: #49333f;
        font-size: 13px;
        font-weight: 600;
    }

    .form-siswa-group input,
    .form-siswa-group select,
    .form-siswa-group textarea {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 12px 13px;
        color: #49333f;
        background: #fff;
        border: 1px solid #e8d5de;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        box-sizing: border-box;
        transition: .2s;
    }

    .form-siswa-group input:focus,
    .form-siswa-group select:focus,
    .form-siswa-group textarea:focus {
        outline: none;
        border-color: #d95791;
        box-shadow: 0 0 0 3px rgba(217, 87, 145, .10);
    }

    .form-siswa-group textarea {
        min-height: 95px;
        resize: vertical;
    }

    .form-siswa-group input[type="file"] {
        padding: 9px;
        background: #fffafd;
    }

    .form-siswa-group small {
        display: block;
        margin-top: 6px;
        color: #8b7b83;
        font-size: 11px;
    }

    .form-siswa-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 10px;
        padding-top: 20px;
        border-top: 1px solid #f2e3e9;
    }

    .btn-simpan-siswa,
    .btn-kembali-siswa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 10px 20px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
    }

    .btn-simpan-siswa {
        color: #fff;
        background: #d95791;
        border: 1px solid #d95791;
    }

    .btn-simpan-siswa:hover {
        background: #c3477e;
    }

    .btn-kembali-siswa {
        color: #c65380;
        background: #fff;
        border: 1px solid #e5c5d4;
    }

    .btn-kembali-siswa:hover {
        background: #fff5f9;
    }

    .pesan-form-siswa {
        margin-bottom: 18px;
        padding: 12px 15px;
        color: #a33e55;
        background: #fff0f2;
        border: 1px solid #f4cbd3;
        border-radius: 8px;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .tambah-siswa {
            margin: 15px auto;
        }

        .tambah-siswa-card {
            padding: 18px;
        }

        .form-siswa-grid {
            grid-template-columns: 1fr;
        }

        .form-siswa-group.full {
            grid-column: auto;
        }

        .form-siswa-actions {
            flex-direction: column;
        }

        .btn-simpan-siswa,
        .btn-kembali-siswa {
            width: 100%;
        }
    }
</style>

<div class="tambah-siswa">

    <div class="tambah-siswa-header">
        <h2>Tambah Data Siswa</h2>
        <p>Masukkan identitas siswa dan tentukan kelasnya.</p>
    </div>

    <div class="tambah-siswa-card">

        <h3>Formulir Data Siswa Baru</h3>

        <?php if ($pesan === 'kosong'): ?>
            <div class="pesan-form-siswa">
                Semua kolom wajib harus diisi dengan benar.
            </div>
        <?php elseif ($pesan === 'username'): ?>
            <div class="pesan-form-siswa">
                Username sudah digunakan. Silakan gunakan username lain.
            </div>
        <?php elseif ($pesan === 'password'): ?>
            <div class="pesan-form-siswa">
                Password minimal harus terdiri dari 6 karakter.
            </div>
        <?php elseif ($pesan === 'gagal'): ?>
            <div class="pesan-form-siswa">
                Data siswa gagal disimpan. Periksa kembali data yang dimasukkan.
            </div>
        <?php elseif ($pesan === 'fotogagal'): ?>
            <div class="pesan-form-siswa">
                Foto gagal diunggah. Periksa kembali file foto.
            </div>
        <?php elseif ($pesan === 'fotobesar'): ?>
            <div class="pesan-form-siswa">
                Ukuran foto maksimal 2 MB.
            </div>
        <?php elseif ($pesan === 'formatfoto'): ?>
            <div class="pesan-form-siswa">
                Format foto harus JPG, PNG, atau WEBP.
            </div>
        <?php endif; ?>

        <div class="info-siswa">
            Isi data siswa pada formulir berikut. Sistem akan membuat akun
            pengguna dengan role siswa dan menghubungkannya dengan kelas
            yang dipilih.
        </div>

        <form
            action="index.php?halaman=tambahsiswa"
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-siswa-grid">

                <div class="form-siswa-group full">
                    <label for="nama">Nama Lengkap Siswa</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap siswa"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-siswa-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="form-siswa-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        minlength="6"
                        required
                    >
                    <small>Password minimal 6 karakter.</small>
                </div>

                <div class="form-siswa-group">
                    <label for="nohp">Nomor HP</label>
                    <input
                        type="tel"
                        id="nohp"
                        name="nohp"
                        placeholder="Masukkan nomor HP"
                        maxlength="20"
                    >
                </div>

                <div class="form-siswa-group">
                    <label for="idkelas">Kelas</label>
                    <select name="idkelas" id="idkelas" required>
                        <option value="">-- Pilih Kelas --</option>

                        <?php foreach ($daftarKelas as $kelas): ?>
                            <option value="<?= (int) $kelas['idkelas']; ?>">
                                <?= $e($kelas['namakelas'] ?? ''); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-siswa-group full">
                    <label for="alamat">Alamat</label>
                    <textarea
                        name="alamat"
                        id="alamat"
                        placeholder="Masukkan alamat siswa"
                    ></textarea>
                </div>

                <div class="form-siswa-group full">
                    <label for="foto">Foto Siswa</label>
                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        accept=".jpg,.jpeg,.png,.webp"
                    >
                    <small>Foto bersifat opsional. Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                </div>

            </div>

            <div class="form-siswa-actions">

                <button type="submit" class="btn-simpan-siswa">
                    Simpan Siswa
                </button>

                <a
                    href="index.php?halaman=siswa"
                    class="btn-kembali-siswa"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>
</div>