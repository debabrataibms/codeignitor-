<?= $this->extend("layouts/master") ?>

<?= $this->section("pageTitle") ?>
Gallery
<?= $this->endSection() ?>

<?= $this->section("mainContent") ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Gallery</h1>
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
                            <a type="button" class="btn btn-outline-primary" href="<?= base_url('admin/gallery/add') ?>">Add New</a>
                        </div>
                        
                        <!-- Bordered Table -->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Sno</th>
                                    <th>
                                        Image  
                                    </th>
                                    <th>
                                        Action  
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($images)) : ?>
                                <?php $i = 1; foreach ($images as $gallery) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td>
                                        <?php if ($gallery['type'] === 'image') : ?>
                                            <img src="<?= base_url('/public/uploads/gallery/' . $gallery['image_file']) ?>"
                                                width="50" heigh="80" onclick="openModal(this.src)">
                                        <?php else : ?>
                                            <a href="<?= esc($gallery['video_url']) ?>" target="_blank">
                                                View Video
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>  
                                        <a href="<?= base_url('admin/gallery/delete/' . $gallery['id']) ?>" onclick="return confirm('Are you sure to delete?')">
                                            <i class="bi bi-trash" style="font-size: 30px; color: red;"></i>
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
<!-- main-panel ends -->
<?= $this->endSection() ?>