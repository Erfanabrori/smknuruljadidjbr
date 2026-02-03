<?php
/**
 * Header Component
 */
?>
<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="<?= url() ?>" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <img src="<?= asset('img/icon/LOGO MI NJ.png') ?>" alt="Logo"
            style="height: 50px; width: auto; margin-right: 15px;">
        <h2 class="m-0 text-primary"><?= APP_NAME ?></h2>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="<?= url() ?>" class="nav-item nav-link <?= isActive('home') ?>">Beranda</a>

            <a href="<?= url('?page=profil') ?>" class="nav-item nav-link <?= isActive('profil') ?>">Profil</a>
            <a href="<?= url('?page=pengumuman') ?>" class="nav-item nav-link <?= isActive('pengumuman') ?>">Pengumuman</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Informasi</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="<?= url('?page=gurudanpegawai') ?>" class="dropdown-item">Guru dan Pegawai</a>
                    <a href="<?= url('?page=alumni') ?>" class="dropdown-item">Alumni</a>
                    <a href="<?= url('?page=fasilitas') ?>" class="dropdown-item">Fasilitas</a>
                    <a href="<?= url('?page=contact') ?>" class="dropdown-item">Info Kontak</a>
                </div>
            </div>
            <a href="<?= url('?page=spmb') ?>" class="nav-item nav-link <?= isActive('spmb') ?>">SPMB</a>

        </div>
    </div>
</nav>
<!-- ===== END NAVBAR ===== -->