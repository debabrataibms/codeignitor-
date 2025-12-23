<?= $this->extend("layouts/master") ?>
<?= $this->section("pageTitle") ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section("mainContent") ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <!-- Sales Card -->
                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card sales-card">

                            <div class="filter">
                                <!-- <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a> -->
                                <!-- <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Filter</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="#">Today</a></li>
                                    <li><a class="dropdown-item" href="#">This Month</a></li>
                                    <li><a class="dropdown-item" href="#">This Year</a></li>
                                </ul> -->
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Unread Contacts</h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>
                                            <?= $contactUnread ?>
                                        </h6>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Sales Card -->

                    <!-- Revenue Card -->
                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card revenue-card">

                            <div class="filter">
                                <!-- <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>Filter</h6>
                                    </li>

                                    <li><a class="dropdown-item" href="#">Today</a></li>
                                    <li><a class="dropdown-item" href="#">This Month</a></li>
                                    <li><a class="dropdown-item" href="#">This Year</a></li>
                                </ul> -->
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Unread Appointment</h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person-circle"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>
                                            <?= $appointmentUnread ?>
                                        </h6>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Revenue Card -->

                </div>
            </div><!-- End Left side columns -->
            <div  class="row">
                <div class="col-lg-12 col-md-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Last 5 Contacts</h5>
                            <div class="card-title" style="display: flex; justify-content: end; margin-bottom: 10px; margin-top: -65px;">
                                <!-- <button type="button" class="btn btn-outline-primary">Add New</button> -->
                                <a type="button" class="btn btn-outline-primary" href="<?= base_url('admin/contacts') ?>">View More</a>
                            </div>
                            <div class="table-responsive-sm">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>
                                                Sno
                                            </th>
                                            <th>
                                                Name
                                            </th>
                                            <th>
                                                Email
                                            </th>
                                            <th>
                                                Phone
                                            </th>
                                            <th>
                                                Subject
                                            </th>
                                            <th>
                                                Message 
                                            </th>
                                            <th>
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i= 1; foreach ($contactMessages as $msg): ?>
                                            <tr class="<?= $msg['is_read'] == 0 ? 'fw-bold table-warning' : '' ?>">
                                                <td> <?= $i++; ?></td>
                                                <td>
                                                    <?= esc($msg['name']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['email']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['phone']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['subject']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['message']) ?>
                                                </td>
                                                <td>
                                                    <?= $msg['is_read'] == 0 ? 'New' : 'Read' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Appointment Last 5</h5>
                            <div class="card-title" style="display: flex; justify-content: end; margin-bottom: 10px; margin-top: -65px;">
                                <!-- <button type="button" class="btn btn-outline-primary">Add New</button> -->
                                <a type="button" class="btn btn-outline-primary" href="<?= base_url('admin/appointment') ?>">View More</a>
                            </div>
                            <div class="table-responsive-sm">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>
                                                Sno
                                            </th>
                                            <th>
                                                Name
                                            </th>
                                            <th>
                                                Email
                                            </th>
                                            <th>
                                                Phone
                                            </th>
                                            <th>
                                                Subject
                                            </th>
                                            <th>
                                                Message
                                            </th>
                                            <th>
                                                Date
                                            </th>
                                            <th>
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i= 1; foreach ($appointmentMessages as $msg): ?>
                                            <tr class="<?= $msg['is_read'] == 0 ? 'fw-bold table-warning' : '' ?>">
                                                <td> <?= $i++; ?></td>
                                                <td>
                                                    <?= esc($msg['name']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['email']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['phone']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['subject']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['message']) ?>
                                                </td>
                                                <td>
                                                    <?= esc($msg['date']) ?>
                                                </td>
                                                <td>
                                                    <?= $msg['is_read'] == 0 ? 'New' : 'Read' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main><!-- End #main -->
<!-- main-panel ends -->
<?= $this->endSection() ?>