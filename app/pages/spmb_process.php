<?php
/**
 * Proses Pendaftaran SPMB
 */

// Create data directory if not exists
$dataDir = dirname(__DIR__) . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$spmbFile = $dataDir . '/spmb_pendaftar.json';

// Load existing data
$pendaftar = [];
if (file_exists($spmbFile)) {
    $pendaftar = json_decode(file_get_contents($spmbFile), true) ?? [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate unique registration number
    $regNumber = 'SPMB-' . date('Ymd') . '-' . str_pad(count($pendaftar) + 1, 4, '0', STR_PAD_LEFT);
    
    // Prepare data
    $newEntry = [
        'id' => $regNumber,
        'tanggal_daftar' => date('Y-m-d H:i:s'),
        'nama' => $_POST['nama'] ?? '',
        'email' => $_POST['email'] ?? '',
        'no_wa' => $_POST['no_wa'] ?? '',
        'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
        'tgl_lahir' => $_POST['tgl_lahir'] ?? '',
        'tempat_lahir' => $_POST['tempat_lahir'] ?? '',
        'alamat' => $_POST['alamat'] ?? '',
        'kelurahan' => $_POST['kelurahan'] ?? '',
        'kecamatan' => $_POST['kecamatan'] ?? '',
        'kota' => $_POST['kota'] ?? '',
        'provinsi' => $_POST['provinsi'] ?? '',
        'nik' => $_POST['nik'] ?? '',
        'nama_ayah' => $_POST['nama_ayah'] ?? '',
        'no_ayah' => $_POST['no_ayah'] ?? '',
        'nama_ibu' => $_POST['nama_ibu'] ?? '',
        'no_ibu' => $_POST['no_ibu'] ?? '',
        'wali' => $_POST['wali'] ?? '',
        'sekolah_asal' => $_POST['sekolah_asal'] ?? '',
        'nilai_ipa' => $_POST['nilai_ipa'] ?? '',
        'nilai_mtk' => $_POST['nilai_mtk'] ?? '',
        'nilai_indo' => $_POST['nilai_indo'] ?? '',
        'nilai_inggris' => $_POST['nilai_inggris'] ?? '',
        'jurusan_1' => $_POST['jurusan_1'] ?? '',
        'jurusan_2' => $_POST['jurusan_2'] ?? '',
        'status' => 'Terima'
    ];
    
    // Handle file uploads
    $uploadDir = dirname(__DIR__) . '/uploads/spmb/' . $regNumber;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $files = ['rapor', 'ijazah', 'akta', 'kk'];
    foreach ($files as $file) {
        if (!empty($_FILES[$file]['name'])) {
            $fileName = $file . '_' . time() . '.' . pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
            $filePath = $uploadDir . '/' . $fileName;
            if (move_uploaded_file($_FILES[$file]['tmp_name'], $filePath)) {
                $newEntry['file_' . $file] = $fileName;
            }
        }
    }
    
    // Save to JSON
    $pendaftar[] = $newEntry;
    file_put_contents($spmbFile, json_encode($pendaftar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // Redirect to confirmation page
    $_SESSION['spmb_id'] = $regNumber;
    header('Location: ' . BASE_URL . '?page=spmb_konfirmasi');
    exit;
}
?>

<div class="container py-5 text-center">
    <div class="alert alert-danger" role="alert">
        <h4 class="alert-heading">Error!</h4>
        <p>Akses halaman ini tidak diizinkan.</p>
    </div>
</div>
