<?php
/**
 * Halaman Konfirmasi Pendaftaran SPMB
 */

$spmbId = $_SESSION['spmb_id'] ?? null;

if (!$spmbId) {
    header('Location: ' . BASE_URL . '?page=spmb');
    exit;
}

$dataDir = dirname(__DIR__) . '/data';
$spmbFile = $dataDir . '/spmb_pendaftar.json';

$pendaftar = [];
if (file_exists($spmbFile)) {
    $pendaftar = json_decode(file_get_contents($spmbFile), true) ?? [];
}

$data = null;
foreach ($pendaftar as $p) {
    if ($p['id'] === $spmbId) {
        $data = $p;
        break;
    }
}

if (!$data) {
    header('Location: ' . BASE_URL . '?page=spmb');
    exit;
}
?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <h1 class="display-5 fw-bold mb-3">Pendaftaran Berhasil!</h1>
                    <p class="lead">Terima kasih telah mendaftar di SMK Nurul Jadid</p>
                </div>
            </div>

            <div class="card border-0 shadow-lg">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5 class="text-primary fw-bold">Nomor Pendaftaran Anda</h5>
                        <div class="display-6 fw-bold text-primary mb-2"><?= $data['id'] ?></div>
                        <p class="text-muted">Simpan nomor ini untuk keperluan selanjutnya</p>
                    </div>

                    <hr class="my-4">

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">Data Pribadi</h6>
                            <table class="table table-sm border-0">
                                <tr>
                                    <td class="text-muted" style="width: 45%;">Nama</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['nama']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['email']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">No. WhatsApp</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['no_wa']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tempat, Tanggal Lahir</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jenis Kelamin</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">Pilihan Jurusan</h6>
                            <table class="table table-sm border-0">
                                <tr>
                                    <td class="text-muted" style="width: 45%;">Pilihan 1</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['jurusan_1']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Pilihan 2</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['jurusan_2']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Asal Sekolah</td>
                                    <td class="fw-bold"><?= htmlspecialchars($data['sekolah_asal']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status</td>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($data['status']) ?></span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Daftar</td>
                                    <td class="fw-bold"><?= date('d-m-Y H:i', strtotime($data['tanggal_daftar'])) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Catatan:</strong> Anda dapat mencetak bukti pendaftaran ini kapan saja melalui halaman cetak bukti.
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <a href="<?= url('?page=spmb_cetak&id=' . $spmbId) ?>" class="btn btn-primary btn-lg" target="_blank">
                            <i class="fas fa-print me-2"></i> Cetak Bukti Pendaftaran
                        </a>
                        <a href="<?= url('') ?>" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-home me-2"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
