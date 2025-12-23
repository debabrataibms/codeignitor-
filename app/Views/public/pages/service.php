<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
Service
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- Service Start -->
<div class="container-fluid service py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary">Our Services</h1>
            <h1 class="mb-5">Explore Our Services</h1>
        </div>
        <div class="row g-4 g-md-0 text-center">
            <?php if(!empty($categori)): ?>
            <?php foreach($categori as $service): ?>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-end wow fadeIn" data-wow-delay="0.1s">
                    <img class="img-fluid" src="<?= base_url('/public/uploads/categories/' . $service['image']) ?>" height="200" alt="" style="height: 200px;">
                    <h3 class="mb-3"><?= esc($service['name']) ?></h3>
                    <a class="btn btn-sm btn-primary text-uppercase" href="<?= base_url('service-details/' . $service['slug']) ?>">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Service End -->
<?= $this->endSection() ?>