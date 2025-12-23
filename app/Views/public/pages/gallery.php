<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
Gallery
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- Gallery Start -->
<div class="container-fluid overflow-hidden py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="mb-5">Explore Our Gallery</h1>
        </div>

        <div class="row g-4 team mb-4">
            <?php if(!empty($images)): ?>
            <?php foreach($images as $gallery): ?>
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <?php if($gallery['type'] == 'image') :  ?>
                    <img class="w-100" src="<?= base_url('/public/uploads/gallery/' . $gallery['image_file']) ?>" height="350" onclick="openModal(this.src)">
                    <?php elseif($gallery['type'] == 'video') : ?>
                    <video class="w-100"
                               height="350"
                               onclick="openVideoModal('<?= base_url($gallery['video_url']) ?>')">
                        <source src="<?= base_url( $gallery['video_url']) ?>" type="video/mp4">
                    </video>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

        
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="img-modal" onclick="closeModal()">
    <span class="close-btn" onclick="closeModal()">×</span>
    <img id="modalImg" class="modal-img">
</div>

<!-- video Model -->
<div id="videoModal" class="img-modal" onclick="closeVideoModal()">
    <span class="close-btn">×</span>
    <video id="modalVideo" controls autoplay class="modal-img"></video>
</div>

<!-- Gallery End -->
<?= $this->endSection() ?>