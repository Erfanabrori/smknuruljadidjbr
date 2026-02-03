<?php
/**
 * Footer Component
 */
?>
<!-- ===== FOOTER ===== -->
<footer class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="text-white mb-3"><?= APP_NAME ?></h5>
                <p class="mb-0">Mari bergabung dan tumbuh bersama Sekolah sebagai tempat membangun masa depan.</p>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="text-white mb-3">Link Cepat</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?= url('') ?>" class="text-light text-decoration-none">Beranda</a></li>
                    <li><a href="<?= url('?page=profil') ?>" class="text-light text-decoration-none">Profil</a></li>
                    <li><a href="<?= url('?page=contact') ?>" class="text-light text-decoration-none">Kontak</a></li>
                    <li><a href="<?= ADMIN_PANEL_URL ?>" class="text-light text-decoration-none">Admin</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h6 class="text-white mb-3">Kontak</h6>
                <p class="mb-1"><i class="fa fa-map-marker-alt me-2"></i><?= isset($schoolInfo['address']) ? $schoolInfo['address'] : 'Jl. KH Salim No. 99 Desa Sumberwringin' ?>, <?= isset($schoolInfo['city']) ? $schoolInfo['city'] : 'Sukowono' ?></p>
                <p class="mb-1"><i class="fa fa-phone-alt me-2"></i><a href="tel:<?= isset($schoolInfo['phone']) ? preg_replace('/\\D+/', '', $schoolInfo['phone']) : '08199400583' ?>" class="text-light text-decoration-none"><?= isset($schoolInfo['phone']) ? $schoolInfo['phone'] : '0819 9400 5833' ?></a></p>
                <p class="mb-3"><i class="fa fa-envelope me-2"></i><a href="mailto:<?= isset($schoolInfo['email']) ? $schoolInfo['email'] : 'smk.nuruljadid.jember@gmail.com' ?>" class="text-light text-decoration-none"><?= isset($schoolInfo['email']) ? $schoolInfo['email'] : 'smk.nuruljadid.jember@gmail.com' ?></a></p>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-light btn-social" href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <hr class="border-light my-4">

        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <a class="text-light text-decoration-none" href="#"><?= APP_NAME ?></a>. All
                Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-muted">Sumberwringin - Sukowono - Jember</small>
            </div>
        </div>
    </div>
</footer>
<!-- ===== END FOOTER ===== -->