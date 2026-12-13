
<?php
$dataSiswa = $dataSiswa ?? [];
$daftarUser = $daftarUser ?? [];
$daftarKelas = $daftarKelas ?? [];

$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$id = (int) ($dataSiswa['idsiswa'] ?? 0);
$idUserAktif = (int) ($dataSiswa['iduser'] ?? 0);
$idKelasAktif = (int) ($dataSiswa['idkelas'] ?? 0);
?>

<style>
    .halaman-edit-siswa {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        padding: 10px 0 30px;
        font-family: 'Poppins', sans-serif;
    }

    .edit-siswa-card {
        width: 100%;
        padding: 30px;
        background: #ffffff;
        border: 1px solid #f3dce7;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(180, 80, 120, 0.07);
    }

    .edit-siswa-header {
        margin-bottom: 28px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f5e5ec;
    }

    .edit-siswa-header h4 {
        margin: 0 0 7px;
        color: #c65380;
        font-size: 21px;
        font-weight: 700;
    }

    .edit-siswa-header p {
        margin: 0;
        color: #8b7881;
        font-size: 13px;
    }

    .edit-siswa-form .form-group {
        margin-bottom: 22px;
    }

    .edit-siswa-form .form-label {
        display: block;
        margin-bottom: 9px;
        color: #75445a;
        font-size: 13px;
        font-weight: 600;
    }

    .edit-siswa-form .form-control,
    .edit-siswa-form .form-select {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #ead5df;
        border-radius: 9px;
        background-color: #ffffff;
        color: #59434d;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        box-shadow: none;
    }

    .edit-siswa-form .form-control:focus,
    .edit-siswa-form .form-select:focus {
        border-color: #d95791;
        box-shadow: 0 0 0 3px rgba(217, 87, 145, 0.12);
        outline: none;
    }

    .edit-siswa-form .form-control[readonly] {
        background: #fff5f9;
        color: #a34b70;
        font-weight: 600;
        cursor: not-allowed;
    }

    .edit-siswa-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f5e5ec;
    }

    .edit-siswa-actions .btn {
        min-height: 42px;
        padding: 10px 19px;
        border-radius: 9px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .btn-simpan-siswa {
        border: none;
        background: #d95791;
        color: #ffffff;
    }

    .btn-simpan-siswa:hover {
        background: #bd4278;
        color: #ffffff;
    }

    .btn-kembali-siswa {
        border: 1px solid #ead5df;
        background: #ffffff;
        color: #8b526c;
    }

    .btn-kembali-siswa:hover {
        background: #fff1f6;
        color: #a63f6b;
    }

    @media (max-width: 768px) {
        .halaman-edit-siswa {
            padding: 5px 0 20px;
        }

        .edit-siswa-card {
            padding: 20px 16px;
            border-radius: 14px;
        }

        .edit-siswa-header h4 {
            font-size: 19px;
        }

        .edit-siswa-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .edit-siswa-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="container-fluid halaman-edit-siswa">

    <div class="edit-siswa-card">

        <div class="edit-siswa-header">
            <h4>Edit Data Siswa</h4>
            <p>Perbarui akun pengguna dan kelas siswa.</p>
        </div>

        <form
            action="index.php?halaman=editsiswa&id=<?= $id; ?>"
            method="POST"
            class="edit-siswa-form"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
            >

            <div class="form-group">
                <label class="form-label" for="idsiswa">
                    ID Siswa
                </label>

                <input
                    type="text"
                    id="idsiswa"
                    class="form-control"
                    value="<?= $id; ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="iduser">
                    Akun Pengguna
                </label>

                <select
                    name="iduser"
                    id="iduser"
                    class="form-select"
                    required
                >
                    <option value="">
                        -- Pilih Akun Pengguna --
                    </option>

                    <?php foreach ($daftarUser as $user): ?>
                        <?php $idUser = (int) ($user['iduser'] ?? 0); ?>

                        <option
                            value="<?= $idUser; ?>"
                            <?= $idUser === $idUserAktif ? 'selected' : ''; ?>
                        >
                            <?= $e($user['nama'] ?? '-'); ?>
                            (<?= $e($user['username'] ?? '-'); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="idkelas">
                    Kelas
                </label>

                <select
                    name="idkelas"
                    id="idkelas"
                    class="form-select"
                    required
                >
                    <option value="">
                        -- Pilih Kelas --
                    </option>

                    <?php foreach ($daftarKelas as $kelas): ?>
                        <?php $idKelas = (int) ($kelas['idkelas'] ?? 0); ?>

                        <option
                            value="<?= $idKelas; ?>"
                            <?= $idKelas === $idKelasAktif ? 'selected' : ''; ?>
                        >
                            <?= $e($kelas['namakelas'] ?? '-'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="edit-siswa-actions">

                <button
                    type="submit"
                    class="btn btn-simpan-siswa"
                >
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>

                <a
                    href="index.php?halaman=siswa"
                    class="btn btn-kembali-siswa"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>
