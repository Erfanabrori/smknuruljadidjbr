<?php
// Ensure $schoolInfo is available
global $schoolInfo;
if (!isset($schoolInfo)) {
    $schoolInfo = [];
}
?>

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Hubungi Kami</h6>
            <h1 class="mb-5">Informasi Kontak</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: #2563EB; border-radius: 50%;">
                                <i class="fa fa-map-marker-alt text-white fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0">Alamat</h4>
                        </div>
                    </div>
                    <p><?= isset($schoolInfo['address']) ? $schoolInfo['address'] : 'Jl. KH Salim No. 99 Desa Sumberwringin' ?></p>
                    <p><?= isset($schoolInfo['city']) ? $schoolInfo['city'] : 'Sukowono' ?> - <?= isset($schoolInfo['district']) ? $schoolInfo['district'] : 'Jember' ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light rounded p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: #2563EB; border-radius: 50%;">
                                <i class="fa fa-phone-alt text-white fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0">Telepon</h4>
                        </div>
                    </div>
                    <p><a href="tel:<?= isset($schoolInfo['phone']) ? preg_replace('/\\D+/', '', $schoolInfo['phone']) : '08199400583' ?>" class="text-dark text-decoration-none"><?= isset($schoolInfo['phone']) ? $schoolInfo['phone'] : '0819 9400 5833' ?></a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-light rounded p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: #2563EB; border-radius: 50%;">
                                <i class="fa fa-envelope text-white fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0">Email</h4>
                        </div>
                    </div>
                    <p><a href="mailto:<?= isset($schoolInfo['email']) ? $schoolInfo['email'] : 'smk.nuruljadid.jember@gmail.com' ?>" class="text-dark text-decoration-none"><?= isset($schoolInfo['email']) ? $schoolInfo['email'] : 'smk.nuruljadid.jember@gmail.com' ?></a></p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h4 class="mb-4">Kirim Pesan Kepada Kami</h4>
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="name" placeholder="Nama Anda" name="name" required>
                                <label for="name">Nama</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" placeholder="Email Anda" name="email" required>
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="subject" placeholder="Subjek" name="subject" required>
                                <label for="subject">Subjek</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Pesan Anda" id="message" style="height: 150px;" name="message" required></textarea>
                                <label for="message">Pesan</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">Kirim Pesan</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <iframe class="w-100 rounded" style="height: 400px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.7829446644404!2d113.80504212346851!3d-8.070098700000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6c1445c47b287%3A0x523457cd4b446579!2sSMK%20Nurul%20Jadid%20Jember!5e0!3m2!1sid!2sid!4v1706851200000" frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
            </div>
        </div>
    </div>
</div>
