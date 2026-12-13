
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dataUser = isset($dataUser) && is_array($dataUser)
    ? $dataUser
    : [];

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$id = (int) ($dataUser['iduser'] ?? 0);
$roleAktif = strtolower(trim((string) ($dataUser['role'] ?? '')));

?>

<style>
    .user-edit-page {
        width: 100%;
        max-width: 100%;
        color: #49343e;
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    }

    .user-edit-page *,
    .user-edit-page *::before,
    .user-edit-page *::after {
        box-sizing: border-box;
    }

    .user-edit-heading {
        margin-bottom: 23px;
    }

    .user-edit-heading h1 {
        margin: 0;
        color: #49343e;
        font-size: 24px;
        font-weight: 800;
    }

    .user-edit-heading p {
        margin: 7px 0 0;
        color: #927d87;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.6;
    }

    .user-edit-card {
        width: 100%;
        max-width: 740px;
        margin: 0 auto;
        padding: 27px 30px;
        background: #fff;
        border: 1px solid #f1e1e9;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(120, 65, 90, .035);
    }

    .user-edit-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 20px;
        margin-bottom: 23px;
        border-bottom: 1px solid #f4e9ee;
    }

    .user-edit-card-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff0f6;
        color: #d95791;
        border-radius: 12px;
        font-size: 19px;
    }

    .user-edit-card-heading h2 {
        margin: 0;
        color: #b94375;
        font-size: 17px;
        font-weight: 800;
    }

    .user-edit-card-heading p {
        margin: 5px 0 0;
        color: #927d87;
        font-size: 12px;
        font-weight: 500;
    }

    .user-edit-group {
        margin-bottom: 19px;
    }

    .user-edit-label {
        display: block;
        margin-bottom: 8px;
        color: #684653;
        font-size: 13px;
        font-weight: 800;
    }

    .user-edit-control {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #eadde4;
        border-radius: 9px;
        background: #fff;
        color: #49343e;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .user-edit-control:focus {
        border-color: #d95791;
        box-shadow: 0 0 0 3px rgba(217, 87, 145, .10);
    }

    .user-edit-control::placeholder {
        color: #b5a3ac;
        font-weight: 500;
    }

    .user-edit-control[readonly] {
        background: #fff6fa;
        color: #a34a70;
        font-weight: 700;
    }

    .user-edit-help {
        display: block;
        margin-top: 7px;
        color: #927d87;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.6;
    }

    .user-edit-role-options {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
    }

    .user-edit-role-option {
        position: relative;
    }

    .user-edit-role-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
    }

    .user-edit-role-option label {
        min-height: 44px;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #eadde4;
        border-radius: 9px;
        background: #fff;
        color: #765b68;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .user-edit-role-option label:hover {
        border-color: #e7a8c4;
        background: #fffafd;
    }

    .user-edit-role-option input:checked + label {
        border-color: #d95791;
        background: #fff0f6;
        color: #bd4278;
    }

    .user-edit-role-option input:focus-visible + label {
        outline: 3px solid rgba(217, 87, 145, .15);
    }

    .user-edit-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 21px;
        margin-top: 24px;
        border-top: 1px solid #f4e9ee;
    }

    .user-edit-btn {
        min-height: 42px;
        padding: 10px 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .user-edit-btn-save {
        border: 1px solid #d95791;
        background: #d95791;
        color: #fff;
        cursor: pointer;
    }

    .user-edit-btn-save:hover {
        border-color: #bd4278;
        background: #bd4278;
        color: #fff;
    }

    .user-edit-btn-back {
        border: 1px solid #eadde4;
        background: #fff;
        color: #765b68;
    }

    .user-edit-btn-back:hover {
        border-color: #edc4d7;
        background: #fff0f6;
        color: #bd4278;
    }

    @media (max-width: 768px) {
        .user-edit-heading h1 {
            font-size: 21px;
        }

        .user-edit-card {
            padding: 21px 17px;
        }
    }

    @media (max-width: 480px) {
        .user-edit-role-options {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .user-edit-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .user-edit-btn {
            width: 100%;
        }
    }
</style>

<div class="user-edit-page">

    <div class="user-edit-heading">
        <h1>Edit Pengguna</h1>
        <p>Perbarui informasi akun pengguna IzinLink.</p>
    </div>

    <section class="user-edit-card">

        <div class="user-edit-card-heading">
            <div class="user-edit-card-icon">
                <i class="bi bi-person-gear"></i>
            </div>

            <div>
                <h2>Informasi Pengguna</h2>
                <p>Periksa dan perbarui informasi akun berikut.</p>
            </div>
        </div>

        <form action="index.php?halaman=updateuser" method="POST">

            <input
                type="hidden"
                name="iduser"
                value="<?= $id ?>"
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($_SESSION['csrf_token'] ?? '') ?>"
            >

            <div class="user-edit-group">
                <label class="user-edit-label" for="iduser_tampil">
                    ID Pengguna
                </label>

                <input
                    type="text"
                    id="iduser_tampil"
                    class="user-edit-control"
                    value="<?= $id ?>"
                    readonly
                >
            </div>

            <div class="user-edit-group">
                <label class="user-edit-label" for="nama">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="nama"
                    id="nama"
                    class="user-edit-control"
                    value="<?= $e($dataUser['nama'] ?? '') ?>"
                    maxlength="100"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="user-edit-group">
                <label class="user-edit-label" for="username">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="user-edit-control"
                    value="<?= $e($dataUser['username'] ?? '') ?>"
                    maxlength="50"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="user-edit-group">
                <label class="user-edit-label" for="password">
                    Password Baru
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="user-edit-control"
                    minlength="6"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                >

                <small class="user-edit-help">
                    <i class="bi bi-info-circle"></i>
                    Password tidak perlu diisi jika tidak ingin mengubahnya.
                </small>
            </div>

            <div class="user-edit-group">
                <label class="user-edit-label">
                    Role Pengguna
                </label>

                <div class="user-edit-role-options">

                    <div class="user-edit-role-option">
                        <input
                            type="radio"
                            name="role"
                            id="role-admin"
                            value="admin"
                            <?= $roleAktif === 'admin' ? 'checked' : '' ?>
                            required
                        >
                        <label for="role-admin">
                            <i class="bi bi-shield-lock"></i>
                            Admin
                        </label>
                    </div>

                    <div class="user-edit-role-option">
                        <input
                            type="radio"
                            name="role"
                            id="role-guru"
                            value="guru"
                            <?= $roleAktif === 'guru' ? 'checked' : '' ?>
                        >
                        <label for="role-guru">
                            <i class="bi bi-person-workspace"></i>
                            Guru
                        </label>
                    </div>

                    <div class="user-edit-role-option">
                        <input
                            type="radio"
                            name="role"
                            id="role-siswa"
                            value="siswa"
                            <?= $roleAktif === 'siswa' ? 'checked' : '' ?>
                        >
                        <label for="role-siswa">
                            <i class="bi bi-mortarboard"></i>
                            Siswa
                        </label>
                    </div>

                </div>
            </div>

            <div class="user-edit-actions">

                <button type="submit" class="user-edit-btn user-edit-btn-save">
                    <i class="bi bi-check-circle"></i>
                    Simpan Perubahan
                </button>

                <a
                    href="index.php?halaman=user"
                    class="user-edit-btn user-edit-btn-back"
                >
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

            </div>

        </form>

    </section>

</div>
