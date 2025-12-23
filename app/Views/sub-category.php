<?= $this->extend('layouts/master') ?>
<?= $this->section('pageTitle') ?>
Services List
<?= $this->endSection() ?>
<?= $this->section('mainContent') ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Service Lists</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"> </h5>
                        <div style="display: flex; justify-content: end; margin-bottom: 10px;">
                            <!-- <button type="button" class="btn btn-outline-primary">Add New</button> -->
                            <a type="button" class="btn btn-outline-primary"
                                href="<?= base_url('admin/service/sub-categories/add') ?>">Add New Service List</a>
                        </div>

                        <!-- Bordered Table -->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Sno</th>
                                    <th>
                                        Service Category
                                    </th>
                                    <th>
                                        Service Name
                                    </th>
                                    <th>
                                        Image
                                    </th>
                                    <th>
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($services_subcategories)) : ?>
                                <?php $i = 1; foreach ($services_subcategories as $category) : ?>
                                <tr>
                                    <td>
                                        <?= $i++ ?>
                                    </td>
                                    <td>
                                        <?= esc($category['category_name']) ?>
                                    </td>
                                    <td>
                                        <?= esc($category['name']) ?>  
                                    </td>
                                    <td>
                                        <img src="<?= base_url('/public/uploads/subcategories/' . $category['image']) ?>"
                                                width="80" height="80">
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/service/sub-categories/delete/' . $category['id']) ?>"
                                            onclick="return confirm('Are you sure to delete?')">
                                            <i class="bi bi-trash" style="font-size: 30px; color: red;"></i>
                                        </a>
                                        <i class=" bi bi-cursor-text " style="font-size: 30px; color: black;"></i>
                                        <a href="<?= base_url('admin/service/sub-categories/edit/' . $category['slug']) ?>"
                                            onclick="return confirm('Are you sure to edit?')">
                                            <i class=" bi bi-pen " style="font-size: 30px; color: green;"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else : ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <!-- End Bordered Table -->
                        <?php if (! empty($pager)) : ?>



                        <?= $pager->links('default', 'pagination') ?>

                    </div>

                    <?php endif; ?>

                </div>
            </div>
        </div><!-- End Left side columns -->
        </div>
    </section>

</main><!-- End #main -->
<?= $this->endSection() ?>