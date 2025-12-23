<?= $this->extend("public/layouts/master") ?>
<?= $this->section('pageTitle') ?>
About US
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                <img class="img-fluid mb-3" src="<?= base_url('public/frontend/img/aboutus.jpg') ?>" alt="">
                <div class="d-flex align-items-center bg-light">
                    <div class="btn-square flex-shrink-0 bg-primary" style="width: 100px; height: 100px;">
                        <i class="fa fa-phone fa-2x text-dark"></i>
                    </div>
                    <div class="px-3">
                        <h3>(+91)-8777401660</h3>
                        <span>Call us direct 24/7 for get a free consultation</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                <h1 class="font-dancing-script text-primary">About Us</h1>
                <p class="mb-4">A Team That Delivers Confidence, Not Just Beauty.
                    With over 25 years of experience, Salon 85 has grown from a single-chair studio to one of Kolkata’s
                    most trusted women salons.
                    We blend expert technique with heartfelt service delivering stunning results, tailored care, and a
                    touch of everyday luxury.
                    Whether it’s a quick grooming fix or a full transformation, we’re here to help you look great and
                    feel unstoppable.
                </p>
            </div>
        </div>
    </div>
</div>
<!-- About End -->
<?= $this->endSection() ?>