
<?php
$tahunSekarang = date('Y');
?>

<style>
    .izin-user-footer {
        background: #ffffff;
        border-top: 1px solid #f2dce6;
        padding: 17px 15px;
        text-align: center;
        color: #967487;
        font-size: 13px;
    }

    .izin-user-footer strong {
        color: #c65380;
    }
</style>

<footer class="izin-user-footer">
    <p class="mb-0">
        &copy; <?= htmlspecialchars($tahunSekarang, ENT_QUOTES, 'UTF-8'); ?>
        <strong>IzinLink</strong>.
        Sistem Informasi Izin Keluar Kelas.
    </p>

    <small>
        SMKN 1 Karang Baru
    </small>
</footer>
