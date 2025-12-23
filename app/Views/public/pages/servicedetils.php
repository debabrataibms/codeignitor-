<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
<?= esc($category['name']) ?>
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<div class="container-fluid overflow-hidden py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="mb-5"><?= esc($category['name']) ?></h1>
        </div>

        <div class="row g-4 team mb-4">
            <?php if(!empty($subcategories)): ?>
            <?php foreach($subcategories as $sub): ?>
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="w-100" src="<?= base_url('/public/uploads/subcategories/' . $sub['image']) ?>" height="350" onclick="openModal(this.src)">
                    <h3 class="mb-3 mt-3"><?= esc($sub['name']) ?></h3>
                </div>

            </div>
            <?php endforeach; ?>
            <?php endif; ?>

        
        </div>
    </div>
</div>

<?= $this->endSection() ?>