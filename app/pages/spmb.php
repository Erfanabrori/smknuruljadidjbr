<?php
/**
 * Halaman SPMB - Pendaftaran Siswa Baru
 */
?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Pendaftaran Siswa Baru</h1>
                <p class="lead text-muted">Selamat datang di SMK Nurul Jadid. Silakan isi formulir pendaftaran berikut dengan lengkap dan benar.</p>
            </div>

            <div class="card border-0 shadow-lg">
                <div class="card-body p-4">
                    <form method="POST" action="<?= url('?page=spmb_process') ?>" enctype="multipart/form-data" id="formSpmb">
                        <!-- SECTION A: DATA PRIBADI -->
                        <div class="mb-5">
                            <h4 class="fw-bold text-primary mb-4">
                                <span class="badge bg-primary me-2">A</span> Data Pribadi
                            </h4>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="nama">Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="no_wa" name="no_wa" placeholder="Nomor WhatsApp" required>
                                        <label for="no_wa">Nomor WhatsApp</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                        <label for="jenis_kelamin">Jenis Kelamin</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                                        <label for="tgl_lahir">Tanggal Lahir</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat Lahir" required>
                                        <label for="tempat_lahir">Tempat Lahir</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat Lengkap" required>
                                    <label for="alamat">Alamat Lengkap</label>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="kelurahan" name="kelurahan" placeholder="Kelurahan/Desa" required>
                                        <label for="kelurahan">Kelurahan/Desa</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="kecamatan" name="kecamatan" placeholder="Kecamatan" required>
                                        <label for="kecamatan">Kecamatan</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="kota" name="kota" placeholder="Kota/Kabupaten" required>
                                        <label for="kota">Kota/Kabupaten</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="provinsi" name="provinsi" placeholder="Provinsi" required>
                                        <label for="provinsi">Provinsi</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="nik" name="nik" placeholder="Nomor Induk Kependudukan" maxlength="16" required>
                                    <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!-- SECTION B: DATA ORANG TUA -->
                        <div class="mb-5">
                            <h4 class="fw-bold text-primary mb-4">
                                <span class="badge bg-primary me-2">B</span> Data Orang Tua
                            </h4>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" placeholder="Nama Ayah" required>
                                        <label for="nama_ayah">Nama Ayah</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="no_ayah" name="no_ayah" placeholder="Nomor Telepon Ayah" required>
                                        <label for="no_ayah">Nomor Telepon Ayah</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="Nama Ibu" required>
                                        <label for="nama_ibu">Nama Ibu</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="no_ibu" name="no_ibu" placeholder="Nomor Telepon Ibu" required>
                                        <label for="no_ibu">Nomor Telepon Ibu</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="wali" name="wali" placeholder="Nama Wali (jika ada)">
                                    <label for="wali">Nama Wali (jika ada)</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!-- SECTION C: DATA SEKOLAH ASAL -->
                        <div class="mb-5">
                            <h4 class="fw-bold text-primary mb-4">
                                <span class="badge bg-primary me-2">C</span> Data Sekolah Asal
                            </h4>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" placeholder="Nama Sekolah Asal" required>
                                    <label for="sekolah_asal">Nama Sekolah Asal</label>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="nilai_ipa" name="nilai_ipa" placeholder="Nilai IPA" min="0" max="100" step="0.01" required>
                                        <label for="nilai_ipa">Nilai IPA</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="nilai_mtk" name="nilai_mtk" placeholder="Nilai Matematika" min="0" max="100" step="0.01" required>
                                        <label for="nilai_mtk">Nilai Matematika</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="nilai_indo" name="nilai_indo" placeholder="Nilai B. Indonesia" min="0" max="100" step="0.01" required>
                                        <label for="nilai_indo">Nilai B. Indonesia</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="nilai_inggris" name="nilai_inggris" placeholder="Nilai B. Inggris" min="0" max="100" step="0.01" required>
                                        <label for="nilai_inggris">Nilai B. Inggris</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!-- SECTION D: PILIHAN JURUSAN -->
                        <div class="mb-5">
                            <h4 class="fw-bold text-primary mb-4">
                                <span class="badge bg-primary me-2">D</span> Pilihan Jurusan
                            </h4>

                            <p class="text-muted mb-3">Pilih 2 jurusan sesuai dengan minat dan potensi Anda. Pilihan pertama adalah prioritas utama.</p>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pilihan 1</label>
                                    <div class="form-floating">
                                        <select class="form-select" id="jurusan_1" name="jurusan_1" required>
                                            <option value="">-- Pilih Jurusan --</option>
                                            <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                                            <option value="TKJ">Teknik Komputer Jaringan (TKJ)</option>
                                            <option value="TM">Teknik Mesin</option>
                                            <option value="TO">Teknik Otomotif</option>
                                            <option value="APK">Administrasi Perkantoran</option>
                                            <option value="AK">Akuntansi</option>
                                        </select>
                                        <label for="jurusan_1">Pilih Jurusan Pertama</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pilihan 2</label>
                                    <div class="form-floating">
                                        <select class="form-select" id="jurusan_2" name="jurusan_2" required>
                                            <option value="">-- Pilih Jurusan --</option>
                                            <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                                            <option value="TKJ">Teknik Komputer Jaringan (TKJ)</option>
                                            <option value="TM">Teknik Mesin</option>
                                            <option value="TO">Teknik Otomotif</option>
                                            <option value="APK">Administrasi Perkantoran</option>
                                            <option value="AK">Akuntansi</option>
                                        </select>
                                        <label for="jurusan_2">Pilih Jurusan Kedua</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!-- SECTION E: UPLOAD DOKUMEN -->
                        <div class="mb-5">
                            <h4 class="fw-bold text-primary mb-4">
                                <span class="badge bg-primary me-2">E</span> Upload Dokumen
                            </h4>

                            <p class="text-muted mb-4">Format yang diizinkan: PDF, JPG, PNG. Ukuran maksimal: 2 MB per file</p>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="rapor" class="form-label fw-bold">Rapor</label>
                                    <input type="file" class="form-control" id="rapor" name="rapor" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <small class="text-muted">File rapor sekolah asal</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ijazah" class="form-label fw-bold">Ijazah</label>
                                    <input type="file" class="form-control" id="ijazah" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <small class="text-muted">File ijazah sekolah asal</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="akta" class="form-label fw-bold">Akta Kelahiran</label>
                                    <input type="file" class="form-control" id="akta" name="akta" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <small class="text-muted">File akta kelahiran</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kk" class="form-label fw-bold">Kartu Keluarga</label>
                                    <input type="file" class="form-control" id="kk" name="kk" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <small class="text-muted">File kartu keluarga</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!-- PERNYATAAN -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="pernyataan" name="pernyataan" required>
                                <label class="form-check-label" for="pernyataan">
                                    Saya menyatakan bahwa semua data yang telah saya isi adalah benar dan sesuai dengan dokumen yang tersedia. Saya siap mengikuti seluruh proses pendaftaran dan penerimaan siswa baru sesuai dengan ketentuan yang berlaku di SMK Nurul Jadid.
                                </label>
                            </div>
                        </div>

                        <!-- BUTTON -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Pendaftaran
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
    }

    .form-floating > label {
        color: #6c757d;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
    }

    hr {
        border-color: rgba(37, 99, 235, 0.1);
    }
</style>
