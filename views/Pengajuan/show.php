
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';

$dataPengajuan = isset($dataPengajuan) && is_array($dataPengajuan)
    ? $dataPengajuan
    : [];

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};

$id = (int) ($dataPengajuan['idpengajuan'] ?? 0);
$namaSiswa = $dataPengajuan['namasiswa'] ?? '-';
$namaGuru = $dataPengajuan['namaguru'] ?? '-';
$tujuan = $dataPengajuan['tujuan'] ?? '-';
$alasan = $dataPengajuan['alasan'] ?? '-';
$waktuKeluar = $dataPengajuan['waktukeluar'] ?? '-';
$status = $dataPengajuan['status'] ?? 'Menunggu';

$role = strtolower(trim($_SESSION['role'] ?? ''));

if ($role === 'administrator') {
    $role = 'admin';
}

if ($role === 'guru piket') {
    $role = 'guru';
}

$isPetugas = in_array($role, ['admin', 'guru'], true);
$isMenunggu = $status === 'Menunggu';

$tokenCSRF = $_SESSION['csrf_token'] ?? '';

if ($status === 'Disetujui') {
    $statusClass = 'status-disetujui';
} elseif ($status === 'Ditolak') {
    $statusClass = 'status-ditolak';
} else {
    $statusClass = 'status-menunggu';
}

if (
    $waktuKeluar !== '-' &&
    strtotime((string) $waktuKeluar) !== false
) {
    $waktuKeluar = date(
        'd-m-Y H:i',
        strtotime((string) $waktuKeluar)
    );
}

$halamanKembali = $role === 'siswa'
    ? 'riwayatpengajuan'
    : 'pengajuan';

?>

<style>
.detail-pengajuan,
.detail-pengajuan * {
    box-sizing: border-box;
}

.detail-pengajuan {
    width: 100%;
    color: #49333f;
    font-family: inherit;
}

.detail-heading {
    margin: 10px 0 24px;
}

.detail-heading h1 {
    margin: 0;
    color: #49333f;
    font-size: 21px;
    font-weight: 700;
}

.detail-heading p {
    margin: 6px 0 0;
    color: #806b78;
    font-size: 12px;
}

.detail-card {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    padding: 28px;
    background: #fff;
    border: 1px solid #f0dce6;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(160, 65, 112, 0.07);
}

.detail-card-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 20px;
    margin-bottom: 22px;
    border-bottom: 1px solid #f0dce6;
}

.detail-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #fce4ef;
    color: #c4477f;
    font-size: 21px;
}

.detail-card-heading h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
}

.detail-card-heading p {
    margin: 4px 0 0;
    color: #806b78;
    font-size: 11px;
}

.detail-information {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.detail-row {
    display: grid;
    grid-template-columns: 190px minmax(0, 1fr);
    align-items: center;
    gap: 15px;
    min-height: 52px;
    padding: 13px 16px;
    background: #fffafd;
    border: 1px solid #f4e6ed;
    border-radius: 10px;
}

.detail-label {
    color: #806b78;
    font-size: 12px;
    font-weight: 600;
}

.detail-value {
    min-width: 0;
    color: #49333f;
    font-size: 13px;
    font-weight: 500;
    overflow-wrap: anywhere;
}

.detail-status {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.status-menunggu {
    background: #fff3d9;
    color: #98620d;
}

.status-disetujui {
    background: #e5f8ed;
    color: #267a49;
}

.status-ditolak {
    background: #ffe9ed;
    color: #b83d58;
}

.detail-notice {
    margin-top: 20px;
    padding: 14px 16px;
    border-radius: 9px;
    background: #fff4f8;
    color: #80536a;
    font-size: 12px;
    line-height: 1.7;
}

.detail-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #f0dce6;
}

.detail-actions form {
    margin: 0;
}

.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 18px;
    border: none;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

.button-setujui {
    background: #278b55;
    color: #fff;
}

.button-setujui:hover {
    background: #1d7043;
    color: #fff;
}

.button-tolak {
    background: #c44762;
    color: #fff;
}

.button-tolak:hover {
    background: #a92f4b;
    color: #fff;
}

.button-kembali {
    background: #fff;
    border: 1px solid #f0dce6;
    color: #806b78;
}

.button-kembali:hover {
    background: #fce4ef;
    color: #a92f68;
}

@media (max-width: 768px) {
    .detail-heading h1 {
        font-size: 18px;
    }

    .detail-heading p {
        font-size: 11px;
    }

    .detail-card {
        padding: 18px 14px;
    }

    .detail-row {
        grid-template-columns: 1fr;
        gap: 6px;
        padding: 13px;
    }

    .detail-label {
        font-size: 11px;
    }

    .detail-value {
        font-size: 12px;
    }

    .detail-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .detail-actions form,
    .detail-button {
        width: 100%;
    }
}

@media (max-width: 420px) {
    .detail-card {
        padding: 15px 11px;
    }

    .detail-heading h1 {
        font-size: 16px;
    }
}
</style>

<div class="detail-pengajuan">

    <div class="detail-heading">
        <h1>Detail Pengajuan Izin</h1>
        <p>Periksa informasi pengajuan izin keluar kelas siswa.</p>
    </div>

    <section class="detail-card">

        <div class="detail-card-heading">
            <div class="detail-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h2>Informasi Pengajuan</h2>
                <p>Rincian lengkap pengajuan izin siswa.</p>
            </div>
        </div>

        <div class="detail-information">

            <div class="detail-row">
                <div class="detail-label">ID Pengajuan</div>
                <div class="detail-value"><?= $e($id); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nama Siswa</div>
                <div class="detail-value"><?= $e($namaSiswa); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nama Guru</div>
                <div class="detail-value"><?= $e($namaGuru); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tujuan</div>
                <div class="detail-value"><?= $e($tujuan); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Alasan</div>
                <div class="detail-value"><?= $e($alasan); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Waktu Keluar</div>
                <div class="detail-value"><?= $e($waktuKeluar); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status Pengajuan</div>
                <div class="detail-value">
                    <span class="detail-status <?= $e($statusClass); ?>">
                        <?= $e($status); ?>
                    </span>
                </div>
            </div>

        </div>

        <?php if ($isPetugas && $isMenunggu): ?>

            <div class="detail-notice">
                <i class="bi bi-info-circle"></i>
                Pengajuan ini masih menunggu keputusan.
                Periksa tujuan dan alasan siswa sebelum menentukan persetujuan.
            </div>

            <div class="detail-actions">

                <form
                    action="<?= $e($baseUrl . '/index.php?halaman=tolak'); ?>"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan izin ini?');"
                >
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $e($tokenCSRF); ?>"
                    >

                    <input
                        type="hidden"
                        name="idpengajuan"
                        value="<?= $id; ?>"
                    >

                    <button type="submit" class="detail-button button-tolak">
                        <i class="bi bi-x-circle"></i>
                        Tolak Pengajuan
                    </button>
                </form>

                <form
                    action="<?= $e($baseUrl . '/index.php?halaman=setujui'); ?>"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan izin ini?');"
                >
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $e($tokenCSRF); ?>"
                    >

                    <input
                        type="hidden"
                        name="idpengajuan"
                        value="<?= $id; ?>"
                    >

                    <button type="submit" class="detail-button button-setujui">
                        <i class="bi bi-check-circle"></i>
                        Setujui Pengajuan
                    </button>
                </form>

            </div>

        <?php elseif ($isPetugas): ?>

            <div class="detail-notice">
                <i class="bi bi-check-circle"></i>
                Pengajuan ini sudah diproses.
                Keputusan: <strong><?= $e($status); ?></strong>.
            </div>

        <?php endif; ?>

        <div class="detail-actions">
            <a
                href="<?= $e($baseUrl . '/index.php?halaman=' . $halamanKembali); ?>"
                class="detail-button button-kembali"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

    </section>

</div>
