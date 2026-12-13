
<?php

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
$nama = $dataUser['nama'] ?? '-';
$username = $dataUser['username'] ?? '-';
$role = ucfirst(strtolower(trim((string) ($dataUser['role'] ?? '-'))));

?>

<style>
    .user-detail-page {
        width: 100%;
        max-width: 100%;
        color: #49343e;
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    }

    .user-detail-page *,
    .user-detail-page *::before,
    .user-detail-page *::after {
        box-sizing: border-box;
    }

    .user-detail-heading {
        margin-bottom: 23px;
    }

    .user-detail-heading h1 {
        margin: 0;
        color: #49343e;
        font-size: 24px;
        font-weight: 800;
    }

    .user-detail-heading p {
        margin: 7px 0 0;
        color: #927d87;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.6;
    }

    .user-detail-card {
        width: 100%;
        max-width: 740px;
        margin: 0 auto;
        padding: 27px 30px;
        background: #fff;
        border: 1px solid #f1e1e9;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(120, 65, 90, .035);
    }

    .user-detail-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 20px;
        margin-bottom: 23px;
        border-bottom: 1px solid #f4e9ee;
    }

    .user-detail-card-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff0f6;
        color: #d95791;
        border-radius: 12px;
        font-size: 20px;
    }

    .user-detail-card-heading h2 {
        margin: 0;
        color: #b94375;
        font-size: 17px;
        font-weight: 800;
    }

    .user-detail-card-heading p {
        margin: 5px 0 0;
        color: #927d87;
        font-size: 12px;
        font-weight: 500;
    }

    .user-detail-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #f1e1e9;
        border-radius: 11px;
    }

    .user-detail-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .user-detail-table tr:not(:last-child) td {
        border-bottom: 1px solid #f1e1e9;
    }

    .user-detail-table td {
        padding: 16px 18px;
        font-size: 13px;
        vertical-align: middle;
    }

    .user-detail-table td:first-child {
        width: 35%;
        background: #fff8fb;
        color: #765b68;
        font-weight: 800;
    }

    .user-detail-table td:last-child {
        color: #49343e;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .user-detail-role {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        background: #fff0f6;
        color: #bd4278;
        font-size: 11px;
        font-weight: 800;
    }

    .user-detail-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 22px;
        margin-top: 23px;
        border-top: 1px solid #f4e9ee;
    }

    .user-detail-btn {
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

    .user-detail-btn-edit {
        border: 1px solid #d95791;
        background: #d95791;
        color: #fff;
    }

    .user-detail-btn-edit:hover {
        border-color: #bd4278;
        background: #bd4278;
        color: #fff;
    }

    .user-detail-btn-back {
        border: 1px solid #eadde4;
        background: #fff;
        color: #765b68;
    }

    .user-detail-btn-back:hover {
        border-color: #edc4d7;
        background: #fff0f6;
        color: #bd4278;
    }

    @media (max-width: 768px) {
        .user-detail-heading h1 {
            font-size: 21px;
        }

        .user-detail-card {
            padding: 21px 17px;
        }

        .user-detail-table td {
            padding: 13px 11px;
            font-size: 12px;
        }
    }

    @media (max-width: 420px) {
        .user-detail-table td:first-child {
            width: 40%;
        }

        .user-detail-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .user-detail-btn {
            width: 100%;
        }
    }
</style>

<div class="user-detail-page">

    <div class="user-detail-heading">
        <h1>Detail Pengguna</h1>
        <p>Informasi lengkap akun pengguna IzinLink.</p>
    </div>

    <section class="user-detail-card">

        <div class="user-detail-card-heading">
            <div class="user-detail-card-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h2>Informasi Pengguna</h2>
                <p>Berikut adalah data akun pengguna.</p>
            </div>
        </div>

        <div class="user-detail-table-wrapper">
            <table class="user-detail-table">
                <tbody>
                    <tr>
                        <td>ID Pengguna</td>
                        <td><?= $id ?></td>
                    </tr>

                    <tr>
                        <td>Nama Lengkap</td>
                        <td><?= $e($nama) ?></td>
                    </tr>

                    <tr>
                        <td>Username</td>
                        <td><?= $e($username) ?></td>
                    </tr>

                    <tr>
                        <td>Role</td>
                        <td>
                            <span class="user-detail-role">
                                <i class="bi bi-person-badge"></i>
                                <?= $e($role) ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="user-detail-actions">

            <a
                href="index.php?halaman=edituser&id=<?= $id ?>"
                class="user-detail-btn user-detail-btn-edit"
            >
                <i class="bi bi-pencil-square"></i>
                Edit Pengguna
            </a>

            <a
                href="index.php?halaman=user"
                class="user-detail-btn user-detail-btn-back"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </section>

</div>
