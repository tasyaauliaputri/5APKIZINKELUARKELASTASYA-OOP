
<?php

$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$pesan = $pesan ?? $_GET['pesan'] ?? $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$daftarPesan = [
    'kosong' => 'Username dan password wajib diisi.',
    'gagal' => 'Username atau password salah.',
    'role' => 'Akun ini bukan akun Administrator.',
    'login_gagal' => 'Username atau password salah.',
    'akses_ditolak' => 'Akun ini tidak memiliki akses Administrator.',
];

if (isset($daftarPesan[$pesan])) {
    $pesan = $daftarPesan[$pesan];
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

?>

<style>
.login-admin-page {
    width: 100%;
    min-height: 80vh;
    padding: 40px 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff8fb;
    box-sizing: border-box;
}

.login-admin-page * {
    box-sizing: border-box;
}

.login-admin-card {
    width: 100%;
    max-width: 420px;
    padding: 35px 32px;
    background: #fff;
    border: 1px solid #f4dce7;
    border-radius: 20px;
    box-shadow: 0 10px 35px rgba(198, 83, 128, .10);
}

.login-admin-logo {
    display: block;
    width: 75px;
    height: 75px;
    object-fit: contain;
    margin: 0 auto 18px;
}

.login-admin-title {
    margin: 0 0 9px;
    text-align: center;
    color: #c65380;
    font-size: 25px;
    font-weight: 700;
}

.login-admin-description {
    margin: 0 0 27px;
    text-align: center;
    color: #98788a;
    font-size: 14px;
    line-height: 1.6;
}

.login-admin-group {
    margin-bottom: 20px;
}

.login-admin-group label {
    display: block;
    margin-bottom: 8px;
    color: #70485b;
    font-size: 14px;
    font-weight: 600;
}

.login-admin-input {
    display: block;
    width: 100%;
    height: 47px;
    padding: 0 14px;
    border: 1px solid #ead4df;
    border-radius: 10px;
    outline: none;
    background: #fffafd;
    font-size: 14px;
}

.login-admin-input:focus {
    border-color: #d95791;
    box-shadow: 0 0 0 3px rgba(217, 87, 145, .12);
}

.login-admin-button {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 10px;
    background: #d95791;
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease;
}

.login-admin-button:hover {
    background: #bd4278;
}

.login-admin-message {
    padding: 12px 14px;
    margin-bottom: 20px;
    border-radius: 9px;
    background: #fff0f0;
    border: 1px solid #f5cccc;
    color: #b42335;
    font-size: 13px;
}

.login-admin-back {
    display: block;
    margin-top: 23px;
    text-align: center;
    color: #c65380;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.login-admin-back:hover {
    text-decoration: underline;
}

@media (max-width: 480px) {
    .login-admin-page {
        padding: 25px 14px;
    }

    .login-admin-card {
        padding: 28px 21px;
    }
}
</style>

<div class="login-admin-page">
    <div class="login-admin-card">

        <img
            src="<?= $e($baseUrl) ?>/assets/images/logo/izinlink.png"
            alt="Logo IzinLink"
            class="login-admin-logo"
            onerror="this.style.display='none'"
        >

        <h2 class="login-admin-title">
            Login Administrator
        </h2>

        <p class="login-admin-description">
            Masuk untuk mengelola seluruh data aplikasi IzinLink.
        </p>

        <?php if (!empty($pesan)): ?>
            <div class="login-admin-message">
                <?= $e($pesan); ?>
            </div>
        <?php endif; ?>

        <form
            action="<?= $e($baseUrl) ?>/index.php?halaman=loginadmin"
            method="POST"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>"
            >

            <div class="login-admin-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="login-admin-input"
                    placeholder="Masukkan username admin"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="login-admin-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="login-admin-input"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-admin-button">
                Masuk sebagai Admin
            </button>

        </form>

        <a
            href="<?= $e($baseUrl) ?>/index.php?halaman=home"
            class="login-admin-back"
        >
            Kembali ke Beranda
        </a>

    </div>
</div>
