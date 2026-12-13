<?php
$kelas = $kelas ?? $dataKelas ?? [];

$idKelas = $kelas['idkelas'] ?? '';
$namaKelas = $kelas['namakelas'] ?? '';

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$basePath = defined('BASE_PATH')
    ? BASE_PATH
    : dirname(__DIR__, 2);
?>

<style>
    * {
        box-sizing: border-box;
    }

    .edit-kelas-layout {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        width: 100%;
        min-height: 100vh;
        background: #fff8fb;
    }

    .edit-kelas-layout > .izin-sidebar {
        flex: 0 0 255px;
        width: 255px;
        min-width: 255px;
        height: 100vh;
        position: sticky;
        top: 0;
        align-self: flex-start;
    }

    .edit-kelas-main {
        flex: 1 1 0;
        width: calc(100% - 255px);
        min-width: 0;
        min-height: 100vh;
        padding: 0;
        overflow-x: hidden;
        background: #fff8fb;
    }

    .edit-kelas-content {
        width: 100%;
        max-width: 1600px;
        min-width: 0;
        padding: 25px 30px 40px;
        margin: 0 auto;
    }

    .edit-kelas-page {
        width: 100%;
        max-width: 950px;
        margin: 25px auto;
    }

    .edit-kelas-heading {
        margin-bottom: 24px;
    }

    .edit-kelas-heading h2 {
        margin: 0 0 8px;
        color: #c4477f;
        font-size: 28px;
        font-weight: 700;
    }

    .edit-kelas-heading p {
        margin: 0;
        color: #806b78;
        font-size: 15px;
    }

    .edit-kelas-card {
        width: 100%;
        padding: 32px;
        background: #fff;
        border: 1px solid #f0dce6;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
    }

    .edit-kelas-card h3 {
        margin: 0 0 28px;
        color: #49333f;
        font-size: 21px;
        font-weight: 700;
    }

    .edit-kelas-group {
        width: 100%;
        margin-bottom: 23px;
    }

    .edit-kelas-group label {
        display: block;
        margin-bottom: 10px;
        color: #49333f;
        font-size: 15px;
        font-weight: 600;
    }

    .edit-kelas-group input {
        display: block;
        width: 100%;
        height: 52px;
        padding: 0 16px;
        border: 1px solid #e8cbd9;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #49333f;
        font-family: inherit;
        font-size: 15px;
    }

    .edit-kelas-group input:focus {
        border-color: #c4477f;
        box-shadow: 0 0 0 3px rgba(196, 71, 127, .10);
    }

    .edit-kelas-group input[readonly] {
        background: #fff3f8;
        color: #806b78;
    }

    .edit-kelas-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
    }

    .edit-kelas-actions button,
    .edit-kelas-actions a {
        min-height: 48px;
        padding: 0 23px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .edit-kelas-actions button {
        border: none;
        background: #c4477f;
        color: #fff;
    }

    .edit-kelas-actions button:hover {
        background: #a92f68;
    }

    .edit-kelas-actions a {
        border: 1px solid #e8cbd9;
        background: #fff;
        color: #c4477f;
    }

    .edit-kelas-actions a:hover {
        background: #fff3f8;
    }

    @media (max-width: 1000px) {
        .edit-kelas-content {
            padding: 22px 20px 35px;
        }

        .edit-kelas-page {
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .edit-kelas-layout {
            display: block;
        }

        .edit-kelas-layout > .izin-sidebar {
            position: fixed;
            height: 100vh;
        }

        .edit-kelas-main {
            width: 100%;
            min-height: 100vh;
        }

        .edit-kelas-content {
            padding: 75px 15px 25px;
        }

        .edit-kelas-page {
            margin: 15px auto;
        }

        .edit-kelas-heading h2 {
            font-size: 23px;
        }

        .edit-kelas-card {
            padding: 22px 18px;
        }

        .edit-kelas-card h3 {
            font-size: 18px;
        }

        .edit-kelas-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .edit-kelas-actions button,
        .edit-kelas-actions a {
            width: 100%;
        }
    }
</style>

<div class="edit-kelas-layout">

    <?php require $basePath . '/views/component/user/sidebar.php'; ?>

    <main class="edit-kelas-main">

        <div class="edit-kelas-content">

            <?php require $basePath . '/views/component/user/navbar.php'; ?>

            <section class="edit-kelas-page">

                <div class="edit-kelas-heading">
                    <h2>Edit Data Kelas</h2>
                    <p>Perbarui informasi kelas.</p>
                </div>

                <div class="edit-kelas-card">

                    <h3>Formulir Edit Kelas</h3>

                    <form action="index.php?halaman=updatekelas" method="POST">

                        <input
                            type="hidden"
                            name="idkelas"
                            value="<?= $e($idKelas) ?>"
                        >

                        <div class="edit-kelas-group">
                            <label for="idkelas">ID Kelas</label>
                            <input
                                type="text"
                                id="idkelas"
                                value="<?= $e($idKelas) ?>"
                                readonly
                            >
                        </div>

                        <div class="edit-kelas-group">
                            <label for="namakelas">Nama Kelas</label>
                            <input
                                type="text"
                                id="namakelas"
                                name="namakelas"
                                value="<?= $e($namaKelas) ?>"
                                placeholder="Masukkan nama kelas"
                                required
                            >
                        </div>

                        <div class="edit-kelas-actions">

                            <button type="submit">
                                <i class="bi bi-save"></i>
                                Simpan Perubahan
                            </button>

                            <a href="index.php?halaman=kelas">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </section>

        </div>

    </main>

</div>