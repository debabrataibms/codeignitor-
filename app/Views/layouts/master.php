<?php
$uri = service('uri');
$segment1 = $uri->getSegment(2); // admin/dashboard -> dashboard
$segment2 = $uri->getSegment(3); // sub route
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>
        <?= $this->renderSection("pageTitle") ?>
    </title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

    <!-- Google Fonts -->
    <!-- <link href="https://fonts.gstatic.com" rel="preconnect"> -->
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
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="<?= base_url('admin/dashboard') ?>" class="logo d-flex align-items-center">
                <!-- <img src="assets/img/logo.png" alt=""> -->
                <span class="d-none d-lg-block">Mishka</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->
        
    </header><!-- End Header -->
    
    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <!-- Suuccess Alert -->
            <?php if (session()->getFlashdata('success')): ?>
                <div id="successAlert" class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link <?= ($segment1 == 'dashboard') ? 'active' : 'collapsed' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-item">
                <a class="nav-link <?= ($segment1 == 'gallery') ? 'active' : 'collapsed' ?>" href="<?= base_url('admin/gallery') ?>">
                    <i class="bi bi-file-image"></i>
                    <span>Gallery</span>
                </a>
            </li><!-- End Gallery Nav -->

            <li class="nav-item">
                <a class="nav-link <?= ($segment1 == 'service') ? '' : 'collapsed' ?>" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-menu-button-wide"></i><span>Service</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a <?= ($segment2 == 'categories') ? '' : 'collapsed' ?> href="<?= base_url('admin/service/categories') ?>">
                            <i class="bi bi-circle"></i><span>Service Category</span>
                        </a>
                    </li>
                    <li>
                        <a class="<?= ($segment2 == 'sub-categories') ? 'active' : '' ?>" href="<?= base_url('admin/service/sub-categories') ?>">
                            <i class="bi bi-circle"></i><span>List</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End Service Nav -->

            <li class="nav-item">
                <a class="nav-link <?= ($segment1 == 'contacts') ? 'active' : 'collapsed' ?>" href="<?= base_url('admin/contacts') ?>">
                    <i class="bi bi-envelope"></i>
                    <span>Contact</span>
                    <?php if (!empty($unreadCount) && $unreadCount > 0): ?>
                        <span class="badge bg-primary badge-number">
                            <?= $unreadCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li><!-- End Contact Page Nav -->

            <li class="nav-item">
                <a class="nav-link <?= ($segment1 == 'appointment') ? 'active' : 'collapsed' ?>" href="<?= base_url('admin/appointment') ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>Appointment</span>
                    <?php if (!empty($unreadCounts) && $unreadCounts > 0): ?>
                        <span class="badge bg-primary badge-number">
                            <?= $unreadCounts ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li><!-- End Appointment Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="<?= base_url('signout') ?>" onclick="return confirm('Are you sure to Logout?')">
                    <i class="bi bi-box-arrow-in-left"></i>
                    <span>Logout</span>
                    
                </a>
            </li><!-- End Logout Nav -->

        </ul>

    </aside><!-- End Sidebar-->

    <!-- body section -->
    <?= $this->renderSection("mainContent") ?>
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
    <script src="<?= base_url('public/backend/js/main.js') ?>"></script>
    <script src="<?= base_url('public/backend/js/custom.js') ?>"></script>

    <!-- <script>
        document.addEventListener("DOMContentLoaded", function () {
        const currentPath = window.location.pathname;

        // সব sidebar link নাও
        const links = document.querySelectorAll('#sidebar-nav .nav-link, #sidebar-nav .nav-content a');

        links.forEach(link => {
            const linkPath = new URL(link.href).pathname;

            // exact match বা parent match
            if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {

                // সব active remove
                document.querySelectorAll('#sidebar-nav .active').forEach(el => {
                    el.classList.remove('active');
                });

                // current link active
                link.classList.add('active');
                link.classList.remove('collapsed');

                // submenu হলে parent open
                const parentCollapse = link.closest('.nav-content');
                if (parentCollapse) {
                    parentCollapse.classList.add('show');

                    const parentLink = parentCollapse.previousElementSibling;
                    if (parentLink) {
                        parentLink.classList.add('active');
                        parentLink.classList.remove('collapsed');
                    }
                }
            }
        });
    });
    </script> -->

</body>

</html>