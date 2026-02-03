<?php
require_once BASE_PATH . '/app/helpers/Helper.php';
admin_require_login();
?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="mb-0">Dashboard Admin</h1>
            <p class="text-muted">Kelola konten guru, alumni, pengumuman, dan fasilitas</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <a href="<?= url('?page=admin_manage&section=gurudanpegawai') ?>" class="text-decoration-none">
                    <div class="p-4 bg-light rounded text-center">
                        <h5>Guru & Pegawai</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?= url('?page=admin_manage&section=alumni') ?>" class="text-decoration-none">
                    <div class="p-4 bg-light rounded text-center">
                        <h5>Alumni</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?= url('?page=admin_manage&section=pengumuman') ?>" class="text-decoration-none">
                    <div class="p-4 bg-light rounded text-center">
                        <h5>Pengumuman</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?= url('?page=admin_manage&section=fasilitas') ?>" class="text-decoration-none">
                    <div class="p-4 bg-light rounded text-center">
                        <h5>Fasilitas</h5>
                    </div>
                </a>
            </div>
        </div>

        <div class="mt-4">
            <a href="<?= url('?page=admin_logout') ?>" class="btn btn-outline-secondary">Logout</a>
        </div>
    </div>
</div>
