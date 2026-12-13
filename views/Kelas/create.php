
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
$basePath = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

/* =====================================================
   RESET HALAMAN
===================================================== */

.create-kelas-layout,
.create-kelas-layout * {
    box-sizing: border-box;
}

.create-kelas-layout {
    display: block;
    width: 100%;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    background: #fff8fb;
    font-family: 'Poppins', sans-serif;
    color: #49333f;
}

/* =====================================================
   SIDEBAR
===================================================== */

.create-kelas-layout > .izin-sidebar {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    bottom: 0 !important;

    width: 255px !important;
    min-width: 255px !important;
    max-width: 255px !important;

    height: 100vh !important;
    height: 100dvh !important;

    z-index: 1100 !important;
}

/* =====================================================
   KONTEN UTAMA LAPTOP
===================================================== */

.create-kelas-main {
    display: block;

    width: calc(100% - 255px);
    max-width: calc(100% - 255px);
    min-width: 0;

    min-height: 100vh;

    margin-left: 255px;
    margin-right: 0;
    padding: 0;

    overflow-x: hidden;
    background: #fff8fb;
}

/* =====================================================
   PEMBUNGKUS KONTEN
===================================================== */

.create-kelas-content {
    width: 100%;
    max-width: 1600px;
    min-width: 0;

    margin: 0 auto;
    padding: 27px 30px;

    box-sizing: border-box;
}

/* =====================================================
   NAVBAR
===================================================== */

.create-kelas-content > .izin-navbar {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

/* =====================================================
   HALAMAN TAMBAH KELAS
===================================================== */

.create-kelas-page,
.create-kelas-page * {
    font-family: 'Poppins', sans-serif;
}

.create-kelas-page {
    display: block;

    width: 100%;
    max-width: 1100px;
    min-width: 0;

    margin: 0 auto;
    padding: 25px 0 40px;

    color: #49333f;
}

/* =====================================================
   JUDUL
===================================================== */

.create-kelas-heading {
    width: 100%;
    margin-bottom: 25px;
}

.create-kelas-heading h1 {
    margin: 0 0 8px;

    color: #c4477f;

    font-size: 25px;
    font-weight: 800;
    line-height: 1.4;
}

.create-kelas-heading p {
    margin: 0;

    color: #806b78;

    font-size: 13px;
    font-weight: 500;
    line-height: 1.7;
}

/* =====================================================
   KARTU FORM
===================================================== */

.create-kelas-card {
    width: 100%;
    min-width: 0;

    padding: 30px;

    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;

    box-shadow: 0 5px 22px rgba(160, 65, 112, .07);
}

.create-kelas-card-heading {
    margin-bottom: 27px;
    padding-bottom: 20px;

    border-bottom: 1px solid #f0dce6;
}

.create-kelas-card-heading h2 {
    display: flex;
    align-items: center;
    gap: 10px;

    margin: 0 0 7px;

    color: #49333f;

    font-size: 19px;
    font-weight: 800;
}

.create-kelas-card-heading h2 i {
    color: #c4477f;
}

.create-kelas-card-heading p {
    margin: 0;

    color: #806b78;

    font-size: 12px;
    font-weight: 500;
    line-height: 1.7;
}

/* =====================================================
   INPUT NAMA KELAS
===================================================== */

.create-kelas-group {
    width: 100%;
    margin-bottom: 25px;
}

.create-kelas-group label {
    display: block;

    margin-bottom: 10px;

    color: #49333f;

    font-size: 14px;
    font-weight: 700;
}

.create-kelas-group input {
    display: block;

    width: 100%;
    max-width: 100%;
    height: 52px;

    padding: 0 16px;

    color: #49333f;
    background: #fff;

    border: 1px solid #ead5e0;
    border-radius: 10px;

    outline: none;

    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;

    transition: .2s;
}

.create-kelas-group input:focus {
    border-color: #c4477f;
    box-shadow: 0 0 0 4px rgba(196, 71, 127, .10);
}

.create-kelas-group input::placeholder {
    color: #b29eaa;
    font-weight: 400;
}

/* =====================================================
   TOMBOL
===================================================== */

.create-kelas-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;

    padding-top: 10px;
}

.create-kelas-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;

    min-height: 46px;
    padding: 0 23px;

    border-radius: 9px;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 700;

    text-decoration: none;
    cursor: pointer;

    transition: .2s;
}

/* SIMPAN */

.create-kelas-save {
    color: #fff;
    background: #c4477f;
    border: 1px solid #c4477f;
}

.create-kelas-save:hover {
    color: #fff;
    background: #a92f68;
    border-color: #a92f68;
}

/* KEMBALI */

.create-kelas-back {
    color: #806b78;
    background: #fff;
    border: 1px solid #ead5e0;
}

.create-kelas-back:hover {
    color: #c4477f;
    border-color: #c4477f;
}

/* =====================================================
   LAPTOP KECIL
===================================================== */

@media (min-width: 901px) and (max-width: 1200px) {

    .create-kelas-content {
        padding: 24px 20px;
    }

    .create-kelas-card {
        padding: 25px;
    }
}

/* =====================================================
   TABLET DAN HP
===================================================== */

@media (max-width: 900px) {

    .create-kelas-layout {
        display: block;
        width: 100%;
        min-height: 100vh;
    }

    .create-kelas-layout > .izin-sidebar {
        position: fixed !important;

        top: 0 !important;
        left: 0 !important;

        width: 270px !important;
        min-width: 270px !important;
        max-width: 85vw !important;

        height: 100vh !important;
        height: 100dvh !important;

        z-index: 1100 !important;
    }

    .create-kelas-main {
        display: block;

        width: 100%;
        max-width: 100%;
        min-width: 0;

        min-height: 100vh;

        margin: 0;
        padding: 0;

        overflow-x: hidden;
    }

    .create-kelas-content {
        width: 100%;
        max-width: 100%;
        min-width: 0;

        margin: 0;
        padding: 70px 14px 20px;
    }

    .create-kelas-page {
        width: 100%;
        max-width: 100%;

        padding: 12px 0 25px;
    }

    .create-kelas-heading {
        margin-bottom: 20px;
    }

    .create-kelas-heading h1 {
        font-size: 21px;
    }

    .create-kelas-heading p {
        font-size: 11px;
    }

    .create-kelas-card {
        padding: 22px 17px;
        border-radius: 13px;
    }

    .create-kelas-card-heading {
        margin-bottom: 22px;
        padding-bottom: 17px;
    }

    .create-kelas-card-heading h2 {
        font-size: 17px;
    }

    .create-kelas-card-heading p {
        font-size: 11px;
    }

    .create-kelas-group label {
        font-size: 13px;
    }

    .create-kelas-group input {
        height: 49px;
        font-size: 13px;
    }

    .create-kelas-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .create-kelas-btn {
        width: 100%;
        min-height: 45px;
    }
}

/* =====================================================
   HP KECIL
===================================================== */

@media (max-width: 380px) {

    .create-kelas-content {
        padding-right: 10px;
        padding-left: 10px;
    }

    .create-kelas-card {
        padding: 18px 13px;
    }

    .create-kelas-heading h1 {
        font-size: 19px;
    }
}
</style>

<div class="create-kelas-layout">

    <?php require $basePath . '/views/component/user/sidebar.php'; ?>

    <main class="create-kelas-main">

        <div class="create-kelas-content">

            <?php require $basePath . '/views/component/user/navbar.php'; ?>

            <section class="create-kelas-page">

                <div class="create-kelas-heading">

                    <h1>Tambah Data Kelas</h1>

                    <p>
                        Masukkan nama kelas yang akan ditambahkan.
                    </p>

                </div>

                <div class="create-kelas-card">

                    <div class="create-kelas-card-heading">

                        <h2>
                            <i class="bi bi-plus-circle"></i>
                            Form Tambah Kelas
                        </h2>

                        <p>
                            Lengkapi nama kelas dengan benar.
                        </p>

                    </div>

                    <form
                        action="<?= $e($baseUrl) ?>/index.php?halaman=simpankelas"
                        method="POST"
                    >

                        <div class="create-kelas-group">

                            <label for="namakelas">
                                Nama Kelas
                            </label>

                            <input
                                type="text"
                                id="namakelas"
                                name="namakelas"
                                placeholder="Contoh: XI RPL 2"
                                maxlength="100"
                                autocomplete="off"
                                required
                            >

                        </div>

                        <div class="create-kelas-actions">

                            <button
                                type="submit"
                                class="create-kelas-btn create-kelas-save"
                            >
                                <i class="bi bi-save"></i>
                                Simpan Kelas
                            </button>

                            <a
                                href="<?= $e($baseUrl) ?>/index.php?halaman=kelas"
                                class="create-kelas-btn create-kelas-back"
                            >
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
