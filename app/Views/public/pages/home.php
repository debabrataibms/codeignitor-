<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
Mishka - Home
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- Hero Start -->
<div class="container-fluid p-0 hero-header bg-light mb-5">
    <div class="container p-0">
        <div class="row g-0 align-items-center">
            <div class="col-lg-6 hero-header-text py-5">
                <div class="py-5 px-3 ps-lg-0">
                    <h1 class="font-dancing-script text-primary animated slideInLeft">Welcome</h1>
                    <h1 class="display-1 mb-4 animated slideInLeft" style="font-size: 40px;">Under One Roof Beauty Salon Premium
                        Haircut|Beauty|Gorming|Hair
                        Extension & Tattoo Services in Kolkata</h1>
                    <div class="row g-4 animated slideInLeft">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="btn-square btn btn-primary flex-shrink-0">
                                    <i class="fa fa-phone text-dark"></i>
                                </div>
                                <div class="px-3">
                                    <h5 class="text-primary mb-0">Call Us</h5>
                                    <p class="fs-5 text-dark mb-0">(+91)-8777401660  (+91)-8777401412</p>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="btn-square btn btn-primary flex-shrink-0">
                                    <i class="fa fa-envelope text-dark"></i>
                                </div>
                                <div class="px-3">
                                    <h5 class="text-primary mb-0">Mail Us</h5>
                                    <p class="fs-5 text-dark mb-0" style="margin-left: 10px;">mishkabeautisalon2@gmail.com</p>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="owl-carousel header-carousel animated fadeIn">
                    <img class=""
                        src="http://st2.depositphotos.com/3250997/9566/i/450/depositphotos_95668560-Pretty-girl-with-unusual-hairstyle-bright-makeup-red-lips-and-manicure-design.-Beauty-face.-Art-nails..jpg"
                        height="675" width="355" alt="">
                    <img class="" src="<?= base_url('public/frontend/img/hero-img2.jpg') ?>" height="675" width="355" alt="">
                    <img class=""
                        src="https://cdn0.weddingwire.in/vendor/4484/3_2/960/jpg/img-9905_15_224484-158333004014275.jpeg"
                        height="675" width="350" alt="">
                    <img class="" src="<?= base_url('public/frontend/img/gallery12.jpg') ?>" height="675" width="350" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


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
                <h1 class="mb-4">Why People Choose Us!</h1>
                <p class="mb-4">A Team That Delivers Confidence, Not Just Beauty.
                    With over 25 years of experience, Salon 85 has grown from a single-chair studio to one of
                    Kolkata’s most trusted women salons.
                    We blend expert technique with heartfelt service delivering stunning results, tailored care, and
                    a touch of everyday luxury.
                    Whether it’s a quick grooming fix or a full transformation, we’re here to help you look great
                    and feel unstoppable.
                </p>
                <a class="btn btn-primary text-uppercase px-5 py-3" href="<?= base_url('about-us') ?>">Read More</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->


<!-- Service Start -->
<div class="container-fluid service py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary">Our Services</h1>
            <h1 class="mb-5">Explore Our Services</h1>
        </div>
        <div class="row g-4 g-md-0 text-center">
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-end wow fadeIn" data-wow-delay="0.1s">
                    <img class="img-fluid" src="<?= base_url('public/frontend/img/hero-img2.jpg') ?>" height="200" alt="" style="height: 200px;">
                    <h3 class="mb-3">Haircut</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-lg-end wow fadeIn" data-wow-delay="0.3s">
                    <img class="img-fluid" src="https://tejaswinimakeupartist.com/wp-content/uploads/2021/06/Marathi-Engagement-Looks-By-Tejaswini-Makeup-Artist-Pune-Mumbai.jpg" alt="" style="height: 200px;">
                    <h3 class="mb-3">Makeup</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-end border-lg-end-0 wow fadeIn"
                    data-wow-delay="0.5s">
                    <img class="img-fluid" src="https://img.freepik.com/premium-photo/beautiful-woman-legs-hands-bamboo-mat_392895-375644.jpg?semt=ais_hybrid&w=740&q=80" alt="" style="height: 200px;">
                    <h3 class="mb-3">Manicure & Pedicure</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-lg-bottom-0 border-lg-end wow fadeIn"
                    data-wow-delay="0.1s">
                    <img class="img-fluid" src="https://mehndidesignes.in/wp-content/uploads/2025/12/mehendi-design-simple-front-hand-2.jpg" alt="" style="height: 200px;">
                    <h3 class="mb-3">Mehendi</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-end wow fadeIn" data-wow-delay="0.3s">
                    <img class="img-fluid" src="<?= base_url('public/frontend/img/working11.jpg') ?>" alt="" style="height: 200px;">
                    <h3 class="mb-3">Tattoo</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 wow fadeIn" data-wow-delay="0.5s">
                    <img class="img-fluid" src="https://images.apollo247.in/pd-cms/cms/2024-02/woman-6557552_1280.jpg?tr=q-80,f-webp,w-450,dpr-3,c-at_max%20450w" alt="" style="height: 200px;">
                    <h3 class="mb-3">Skin Care</h3>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                <a class="btn btn-sm btn-primary text-uppercase" href="<?= base_url('service') ?>">Explore More Service<i
                        class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- Working Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="mb-5">Our Working</h1>
        </div>
        <div class="row">
            <div class="owl-carousel testimonial-carousel header-carousel animated fadeIn col-md-6">
                <div class="text-center bg-light p-4">
                    <img class="mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working.jpg')?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working2.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working3.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working4.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working9.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working11.jpg') ?>" alt="">
                    
                </div>
            </div>
            <div class="owl-carousel testimonial-carousel header-carousel animated fadeIn col-md-6">
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working5.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working6.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working7.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working8.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working10.jpg') ?>" alt="">
                    
                </div>
                <div class="text-center bg-light p-4">
                    <img class="img-fluid mx-auto border p-1 mb-3" src="<?= base_url('public/frontend/img/working12.jpg') ?>" alt="">
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Working End -->

<!-- Gallery Start -->
<div class="container-fluid overflow-hidden py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="font-dancing-script text-primary"></h1>
            <h1 class="mb-5">Explore our Gallery</h1>
        </div>
        <div class="row g-4 team">
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="w-100" src="<?= base_url('public/frontend/img/gallery.jpg') ?>" height="350" onclick="openModal(this.src)">
                </div>
            </div>

            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="w-100" src="<?= base_url('public/frontend/img/gallery2.jpg') ?>" height="350" onclick="openModal(this.src)">
                </div>
            </div>

            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="w-100" src="<?= base_url('public/frontend/img/gallery3.jpg') ?>" height="350" onclick="openModal(this.src)">
                </div>
            </div>

            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="w-100" src="<?= base_url('public/frontend/img/gallery4.jpg') ?>" height="350" onclick="openModal(this.src)">
                </div>
            </div>
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                <a class="btn btn-sm btn-primary text-uppercase" href="<?= base_url('gallery') ?>">Explore Our Gallery <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <!-- Image Modal -->
            <div id="imageModal" class="img-modal" onclick="closeModal()">
                <span class="close-btn" onclick="closeModal()">×</span>
                <img id="modalImg" class="modal-img">
            </div>
        </div>
    </div>
</div>
<!-- Gallery End -->

<!-- Brands Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary"></h1>
            <h1 class="mb-5">Premium Brands We Use</h1>
        </div>
        <div class="row g-4 g-md-0 text-center">
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-end wow fadeIn" data-wow-delay="0.1s">
                    <img class="img-fluid" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRT_EDMW4UuGizgyg8Czc0jTNnuc89GUMNUFA&s"
                        width="100" height="100" alt="">
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-lg-end wow fadeIn" data-wow-delay="0.3s">
                    <img class="img-fluid" src="https://shahnaz.in/cdn/shop/files/logo_a1a3217f-f63e-4032-840b-932a45a330d2.png?height=628&pad_color=ffffff&v=1734088264&width=1200"
                        width="100" height="100" alt="">
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-end border-lg-end-0 wow fadeIn"
                    data-wow-delay="0.5s">
                    <img class="img-fluid" src="https://salon85.co.in/wp-content/uploads/2025/07/LOreal-Symbol-1-1.webp"
                        width="100" height="100" alt="">
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-bottom border-lg-bottom-0 border-lg-end wow fadeIn"
                    data-wow-delay="0.1s">
                    <img class="img-fluid"
                        src="https://images.seeklogo.com/logo-png/8/2/matrix-logo-png_seeklogo-89333.png" width="100"
                        height="100" alt="">
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-item h-100 p-4 border-end wow fadeIn" data-wow-delay="0.3s">
                    <img class="img-fluid" src="https://salon85.co.in/wp-content/uploads/2025/08/Professional-o3.webp"
                        width="100" height="100" alt="">
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- Brands End -->
<?= $this->endSection() ?>