<?php
/**
 * Halaman Cetak Bukti Pendaftaran SPMB
 */

$spmbId = $_GET['id'] ?? null;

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
    ?>
    <div class="container py-5 text-center">
        <div class="alert alert-danger" role="alert">
            <h4 class="alert-heading">Data tidak ditemukan!</h4>
            <p>Nomor pendaftaran tidak valid.</p>
        </div>
    </div>
    <?php
    exit;
}

// Get school info from config
global $schoolInfo;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - <?= htmlspecialchars($data['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }
            .no-print {
                display: none !important;
            }
            .bukti-container {
                box-shadow: none;
                margin: 0;
                border-radius: 0;
            }
        }
        
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .bukti-container {
            background: white;
            padding: 50px;
            margin: 20px auto;
            max-width: 850px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .header-bukti {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 35px;
            line-height: 1.4;
        }
        
        .header-bukti img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        
        .document-title {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .document-title h2 {
            color: #2563eb;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .nomor-pendaftaran {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 2px solid #2563eb;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            margin-bottom: 35px;
        }
        
        .nomor-pendaftaran .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }
        
        .nomor-pendaftaran .nomor {
            font-size: 42px;
            font-weight: 900;
            color: #2563eb;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }
        
        .nomor-pendaftaran .tanggal {
            font-size: 12px;
            color: #888;
            font-weight: 500;
        }
        
        .content-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .section {
            break-inside: avoid;
        }
        
        .section-title {
            background: #2563eb;
            color: white;
            padding: 12px 16px;
            border-radius: 6px;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-row {
            display: flex;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .data-label {
            width: 40%;
            color: #6b7280;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .data-value {
            width: 60%;
            color: #1f2937;
            font-weight: 600;
            font-size: 12px;
        }
        
        .section-full {
            grid-column: 1 / -1;
        }
        
        .footer-bukti {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 3px solid #e5e7eb;
            text-align: center;
        }
        
        .footer-bukti p {
            font-size: 12px;
            color: #666;
            margin: 8px 0;
            line-height: 1.6;
        }
        
        .footer-bukti .signature-section {
            margin-top: 25px;
            display: flex;
            justify-content: space-around;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-box .line {
            border-top: 2px solid #333;
            margin: 40px 0 5px 0;
            height: 0;
        }
        
        .signature-box .name {
            font-size: 11px;
            font-weight: 600;
            color: #333;
        }
        
        .button-group {
            text-align: center;
            margin-top: 30px;
            gap: 10px;
        }
        
        .button-group a, .button-group button {
            margin: 0 5px;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(37, 99, 235, 0.03);
            pointer-events: none;
            z-index: -1;
            font-weight: 900;
        }
        
        .status-badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="watermark">SMK NURUL JADID</div>
    
    <div class="bukti-container">
        <!-- Header -->
        <div class="header-bukti">
            <img src="<?= 'img/kop_smknj.png' ?>" alt="Kop SMK Nurul Jadid">
        </div>
        
        <!-- Judul Dokumen -->
        <div class="document-title">
            <h2>Bukti Pendaftaran SPMB</h2>
        </div>
        
        <!-- Nomor Pendaftaran -->
        <div class="nomor-pendaftaran">
            <div class="label">Nomor Pendaftaran</div>
            <div class="nomor"><?= htmlspecialchars($data['id']) ?></div>
            <div class="tanggal">Tanggal: <?= date('d F Y, H:i', strtotime($data['tanggal_daftar'])) ?></div>
        </div>
        
        <!-- Konten Data -->
        <div class="content-sections">
            <!-- Data Pribadi -->
            <div class="section">
                <div class="section-title">Data Pribadi</div>
                <div class="data-row">
                    <div class="data-label">Nama Lengkap</div>
                    <div class="data-value"><?= htmlspecialchars($data['nama']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Jenis Kelamin</div>
                    <div class="data-value"><?= htmlspecialchars($data['jenis_kelamin']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">TTL</div>
                    <div class="data-value"><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Email</div>
                    <div class="data-value"><?= htmlspecialchars($data['email']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">WhatsApp</div>
                    <div class="data-value"><?= htmlspecialchars($data['no_wa']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">NIK</div>
                    <div class="data-value"><?= htmlspecialchars($data['nik']) ?></div>
                </div>
            </div>
            
            <!-- Data Sekolah Asal -->
            <div class="section">
                <div class="section-title">Sekolah Asal</div>
                <div class="data-row">
                    <div class="data-label">Nama Sekolah</div>
                    <div class="data-value"><?= htmlspecialchars($data['sekolah_asal']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Nilai IPA</div>
                    <div class="data-value"><?= htmlspecialchars($data['nilai_ipa']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Nilai Matematika</div>
                    <div class="data-value"><?= htmlspecialchars($data['nilai_mtk']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Nilai B. Indonesia</div>
                    <div class="data-value"><?= htmlspecialchars($data['nilai_indo']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Nilai B. Inggris</div>
                    <div class="data-value"><?= htmlspecialchars($data['nilai_inggris']) ?></div>
                </div>
            </div>
            
            <!-- Pilihan Jurusan & Status -->
            <div class="section">
                <div class="section-title">Pilihan Jurusan</div>
                <div class="data-row">
                    <div class="data-label">Pilihan 1</div>
                    <div class="data-value"><?= htmlspecialchars($data['jurusan_1']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Pilihan 2</div>
                    <div class="data-value"><?= htmlspecialchars($data['jurusan_2']) ?></div>
                </div>
            </div>
            
            <!-- Alamat -->
            <div class="section">
                <div class="section-title">Alamat Lengkap</div>
                <div class="data-row">
                    <div class="data-label">Jalan</div>
                    <div class="data-value"><?= htmlspecialchars($data['alamat']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Kelurahan</div>
                    <div class="data-value"><?= htmlspecialchars($data['kelurahan']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Kecamatan</div>
                    <div class="data-value"><?= htmlspecialchars($data['kecamatan']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Kota</div>
                    <div class="data-value"><?= htmlspecialchars($data['kota']) ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Provinsi</div>
                    <div class="data-value"><?= htmlspecialchars($data['provinsi']) ?></div>
                </div>
            </div>
            
            <!-- Status -->
            <div class="section">
                <div class="section-title">Status Pendaftaran</div>
                <div class="data-row">
                    <div class="data-label">Status</div>
                    <div class="data-value"><span class="status-badge">✓ <?= htmlspecialchars($data['status']) ?></span></div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer-bukti">
            <p><strong>Keterangan Penting:</strong></p>
            <p>Bukti pendaftaran ini adalah sah dan dapat digunakan sebagai bukti resmi pendaftaran calon peserta didik di SMK Nurul Jadid. Simpan baik-baik untuk keperluan di tahap selanjutnya.</p>
            
            <div class="signature-section">
                <div class="signature-box">
                    <p style="font-size: 11px; margin-bottom: 50px;">Pendaftar</p>
                    <div class="line"></div>
                    <p class="name"><?= htmlspecialchars($data['nama']) ?></p>
                </div>
                <div class="signature-box">
                    <p style="font-size: 11px; margin-bottom: 50px;">Panitia SPMB</p>
                    <div class="line"></div>
                    <p class="name">SMK Nurul Jadid</p>
                </div>
            </div>
            
            <p style="margin-top: 30px; font-size: 11px; color: #999;">
                Dicetak: <?= date('d F Y \\p\\u\\k\\u\\l H:i:s') ?> | 
                ID: <?= htmlspecialchars($data['id']) ?>
            </p>
        </div>
    </div>
    
    <!-- Button Aksi (Tidak akan dicetak) -->
    <div class="button-group no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" class="btn btn-primary btn-lg" style="margin-right: 10px;">
            <i class="fas fa-print me-2"></i> Cetak / Simpan PDF
        </button>
        <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-lg">
            <i class="fas fa-home me-2"></i> Kembali ke Beranda
        </a>
    </div>
</body>
</html>
