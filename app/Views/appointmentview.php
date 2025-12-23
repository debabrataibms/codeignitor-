<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>
        <?= esc($message['subject']) ?>
    </title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= base_url('public/backend/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/quill/quill.snow.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/quill/quill.bubble.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/remixicon/remixicon.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/backend/vendor/simple-datatables/style.css') ?>" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="<?= base_url('public/backend/css/style.css') ?>" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <main id="main" class="view">

        <div class="pagetitle">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/appointment') ?>">Back</a></li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <!-- <h5 class="card-title">Message</h5> -->
                            <!-- Sender Info -->
                            <div class="mb-3 mt-3 display-flex flex-column justify-content-space-between">
                                <p class="mb-1 d-flex">
                                    <strong style="width: 650px;">Name:</strong> <?= esc($message['name']) ?>
                                </p>
                                <p class="mb-1 d-flex">
                                    <strong style="width: 650px;">Email:</strong> <?= esc($message['email']) ?>
                                </p>
                                <p class="mb-1 d-flex">
                                    <strong style="width: 650px;">Phone:</strong> <?= esc($message['phone']) ?>
                                </p>
                                <p class="mb-1 d-flex">
                                    <strong style="width: 650px;">Subject:</strong> <?= esc($message['subject']) ?>
                                </p>
                                <p class="mb-1 d-flex">
                                    <strong style="width: 650px;">Date:</strong> <?= esc($message['date']) ?>
                                </p>
                            </div>
                            <hr>
                            <!-- Message Body -->
                            <div>
                                <h6 class="fw-bold">Message</h6>
                                <p><?= nl2br(esc($message['message'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; Copyright <strong><span>Mishka</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
            Designed by <a href="https://www.earthtechnology.co.in/" target="_blank">Earth Technology</a>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?= base_url('public/backend/vendor/apexcharts/apexcharts.min.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/chart.js/chart.umd.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/echarts/echarts.min.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/quill/quill.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/simple-datatables/simple-datatables.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/tinymce/tinymce.min.js') ?>"></script>
    <script src="<?= base_url('public/backend/vendor/php-email-form/validate.js') ?>"></script>

    <!-- Template Main JS File -->
    <script src="<?= base_url('public/backend/assets/js/main.js') ?>"></script>

</body>

</html>