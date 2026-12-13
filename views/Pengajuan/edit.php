
<?php
$dataPengajuan = $dataPengajuan ?? [];
$e = static fn($value) => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$id = (int) ($dataPengajuan['idpengajuan'] ?? 0);
$waktu = $dataPengajuan['waktukeluar'] ?? '';
$waktu = $waktu ? date('Y-m-d\TH:i', strtotime($waktu)) : '';
?>

<style>
    .form-pengajuan {
        max-width: 750px;
        margin: 20px auto;
        padding: 25px;
        background: white;
        border: 1px solid #f4dce7;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(180, 80, 120, .06);
    }
    .form-pengajuan h4 { color: #c65380; font-weight: 700; }
    .form-pengajuan .form-label { font-weight: 600; color: #75445a; }
    .btn-pink {
        background: #d95791;
        color: white;
        border: 0;
        border-radius: 9px;
        padding: 9px 18px;
    }
    .btn-pink:hover { background: #bd4278; color: white; }
</style>

<div class="container">
    <div class="form-pengajuan">
        <h4 class="mb-1">Edit Pengajuan Izin</h4>
        <p class="text-muted mb-4">Perbarui informasi pengajuan izin.</p>

        <form action="index.php?halaman=editpengajuan&id=<?= $id; ?>" method="POST">
            <input type="hidden" name="csrf_token"
                value="<?= $e($_SESSION['csrf_token'] ?? ''); ?>">

            <div class="mb-3">
                <label class="form-label">ID Pengajuan</label>
                <input type="text" class="form-control"
                    value="<?= $id; ?>" readonly>
            </div>

            <div class="mb-3">
                <label for="tujuan" class="form-label">Tujuan</label>
                <select name="tujuan" id="tujuan" class="form-select" required>
                    <?php
                    $daftarTujuan = ['UKS', 'Kantor', 'Toilet', 'Perpustakaan', 'Lainnya'];
                    foreach ($daftarTujuan as $tujuan):
                    ?>
                        <option value="<?= $e($tujuan); ?>"
                            <?= ($dataPengajuan['tujuan'] ?? '') === $tujuan ? 'selected' : ''; ?>>
                            <?= $e($tujuan); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="alasan" class="form-label">Alasan</label>
                <textarea name="alasan" id="alasan" class="form-control"
                    rows="4" required><?= $e($dataPengajuan['alasan'] ?? ''); ?></textarea>
            </div>

            <div class="mb-4">
                <label for="waktukeluar" class="form-label">Waktu Keluar</label>
                <input type="datetime-local" name="waktukeluar"
                    id="waktukeluar" class="form-control"
                    value="<?= $e($waktu); ?>" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-pink">Simpan Perubahan</button>
                <a href="index.php?halaman=pengajuan" class="btn btn-light border">Kembali</a>
            </div>
        </form>
    </div>
</div>
