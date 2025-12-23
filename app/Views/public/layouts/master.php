<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $this->renderSection("pageTitle") ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="<?= base_url('public/frontend/img/favicon.ico') ?>" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Playfair+Display:wght@500&family=Work+Sans&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('public/frontend/lib/animate/animate.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/frontend/lib/owlcarousel/assets/owl.carousel.min.css') ?>" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('public/frontend/css/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('public/frontend/css/style.css') ?>" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <div class="container-fluid bg-light sticky-top p-0">
        <nav class="navbar navbar-expand-lg navbar-light p-0">
            <a href="<?= base_url('home') ?>" class="navbar-brand bg-primary py-4 px-5 me-0">
                <!-- <h1 class="mb-0"><i class="bi bi-scissors"></i>Salone</h1> -->
                <img class="" src="<?= base_url('public/frontend/img/logo2.png') ?>" width="150" height="80" alt="">
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse p-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="<?= base_url('/') ?>" class="nav-item nav-link">Home</a>
                    <a href="<?= base_url('about-us') ?>" class="nav-item nav-link">About</a>
                    <a href="<?= base_url('service') ?>" class="nav-item nav-link">Service</a>
                    <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">More</a>
                        <div class="dropdown-menu bg-light mt-2">
                            <a href="team.html" class="dropdown-item">Our Team</a>
                        </div>
                    </div> -->
                    <a href="<?= base_url('gallery') ?>" class="nav-item nav-link">Gallery</a>
                    <a href="<?= base_url('contact-us') ?>" class="nav-item nav-link">Contact</a>
                </div>
                <a class="btn btn-sm btn-primary" href="<?= base_url('appointment') ?>">Appointment</a>
            </div>
        </nav>
          <!-- success message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div id="successAlert" class="alert alert-success" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- error message -->
        <?php if(session()->getFlashdata('errors')): ?>
            <script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: `
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <p><?= esc($error) ?></p>
                    <?php endforeach; ?>
                `
            });
            </script>
        <?php endif; ?>
    </div>
    <!-- Navbar End -->


   <?= $this->renderSection('mainBody') ?>


    <!-- Footer Start -->
    <div class="container-fluid footer position-relative bg-dark text-white-50 py-5 mt-5 wow fadeIn"
        data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-6 pe-lg-5">
                    <a href="index.html" class="navbar-brand">
                        <!-- <h1 class="display-5 text-primary mb-0"><i class="bi bi-scissors"></i>Salone</h1> -->
                        <img class="display-5 mb-3" src="<?= base_url('public/frontend/img/footerlogo.png') ?>" width="230" height="150" alt="">

                    </a>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-2"></i>Mollargate, Maheshtala, Kolkata 700142</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-2"></i>(+91)-8777401660 / +91 877 740 1412</p>
                    <p><i class="fa fa-envelope me-2"></i>mishkabeautisalon2@gmail.com</p>
                    <div class="d-flex justify-content-start mt-4">
                        <a class="btn btn-sm-square btn-primary me-3" href="https://www.facebook.com/share/1BdsgwzZxN/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-sm-square btn-primary me-3" href="https://www.instagram.com/mishka.699?utm_source=qr&igsh=MTN3bjh1djc3c2N6bA==" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <div class="row g-4">
                        <div class="col-sm-6 mt-20">
                            <h5 class="text-primary mb-4">Quick Links</h5>
                            <a class="btn btn-link" href="">About Us</a>
                            <a class="btn btn-link" href="">Contact Us</a>
                            <a class="btn btn-link" href="">Our Services</a>
                            <a class="btn btn-link" href="">Terms & Condition</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid bg-dark text-white border-top border-secondary py-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#">Mishka Family Salon</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">

                    <!--/*** The author’s attribution link must remain intact in the template. ***/-->
                    <!--/*** If you wish to remove this credit link, please purchase the Pro Version . ***/-->
                    Designed By <a class="border-bottom" href="https://www.earthtechnology.co.in/" target="_blank">Earth Technology</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('public/frontend/lib/wow/wow.min.js') ?>"></script>
    <script src="<?= base_url('public/frontend/lib/easing/easing.min.js') ?>"></script>
    <script src="<?= base_url('public/frontend/lib/waypoints/waypoints.min.js') ?>"></script>
    <script src="<?= base_url('public/frontend/lib/counterup/counterup.min.js') ?>"></script>
    <script src="<?= base_url('public/frontend/lib/owlcarousel/owl.carousel.min.js') ?>"></script>
    <!-- Template Javascript -->
    <script src="<?= base_url('public/frontend/js/main.js') ?>"></script>
    <!-- sweet alert cdn -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>