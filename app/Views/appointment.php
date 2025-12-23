<?= $this->extend('layouts/master') ?>
<?= $this->section('pageTitle') ?>
Appointment
<?= $this->endSection() ?>
<?= $this->section('mainContent') ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Appointment</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>

                        <!-- Table with stripped rows -->
                        <table class="table datatable">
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
                                     Date
                                    </th>
                                    <th>
                                    Message
                                    </th>
                                    <th>
                                    Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($messages)) : ?>
                                <?php $i = 1; foreach ($messages as $message) : ?>
                                <tr class="<?= $message['is_read'] == 0 ? 'table-warning fw-bold' : '' ?>">
                                    <td>
                                        <?= $i++; ?>
                                    </td>
                                    <td>
                                        <?= esc($message['name']) ?>
                                    </td>
                                    <td>
                                        <?= esc($message['email']) ?>
                                    </td>
                                    <td>
                                        <?= esc($message['phone']) ?>
                                    </td>
                                    <td>
                                        <?= esc($message['subject']) ?>
                                    </td>
                                    <td>
                                        <?= esc($message['date']) ?>
                                    </td>
                                    <td>
                                        <?= esc($message['message']) ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/appointment/delete/' . $message['id']) ?>"
                                            onclick="return confirm('Are you sure to delete?')">
                                            <i class="bi bi-trash" style="font-size: 30px; color: red;"></i>
                                        </a>
                                        <a href="<?= base_url('admin/appointment/view/' . $message['slug']) ?>">
                                            <i class="bi bi-eye" style="font-size: 30px; color: green;"></i>
                                        </a>

                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else : ?>
                                <?php endif; ?>

                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                        <?php if (! empty($pager)) : ?>



                        <?= $pager->links('default', 'pagination') ?>

                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
        </div>
    </section>

</main><!-- End #main -->
<?= $this->endSection() ?>