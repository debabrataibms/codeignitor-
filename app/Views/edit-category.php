<?= $this->extend('layouts/master') ?>
<?= $this->section('PageTitle') ?>
Edit Service Name
<?= $this->endSection() ?>
<?= $this->section('mainContent') ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Edit Service Category</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>
                        <div style="display: flex; justify-content: end; margin-bottom: 3px;">
                            <!-- <button type="button" class="btn btn-outline-primary">Add New</button> -->
                            <a type="button" class="btn btn-outline-primary"
                                href="<?= base_url('admin/service/categories') ?>">Back</a>
                        </div>
                        <!-- Vertical Form -->
                        <form class="row g-3" action="<?= base_url("admin/service/categories/update/" . $category['slug']) ?>" method="POST"
                            enctype="multipart/form-data">
                           
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Service Category</label>
                                <input type="text" name="name" value="<?= esc(old('name') ?? $category['name']) ?>" class="form-control" id="inputNanme4"
                                    placeholder="Enter Service Name">
                            </div>
                            <div class="col-12">
                                <label for="inputAddress" class="form-label">Upload Image</label>
                                <input type="file" name="image" class="form-control" id="imageInput">

                                <?php if (!empty($category['image'])): ?>
                                    <img
                                        src="<?= base_url('public/uploads/categories/' . $category['image']) ?>"
                                        style="margin-top:10px; max-width:200px;" id="imagePreview">
                                <?php endif; ?>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <!-- <button type="reset" class="btn btn-secondary">Reset</button> -->
                                <a type="reset" class="btn btn-secondary"
                                    href="<?= base_url('admin/service/categories') ?>">Reset</a>
                            </div>
                        </form><!-- Vertical Form -->

                    </div>
                </div>
            </div>
        </div><!-- End Left side columns -->

    </section>

</main><!-- End #main -->
<?= $this->endSection() ?>