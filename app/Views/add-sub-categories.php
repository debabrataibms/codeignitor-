<?= $this->extend('layouts/master') ?>
<?= $this->section('pageTitle') ?>
Add Service List
<?= $this->endSection() ?>
<?= $this->section('mainContent') ?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>New Service List</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>
                        <div style="display: flex; justify-content: end; margin-bottom: 10px;">
                            <!-- <button type="button" class="btn btn-outline-primary">Add New</button> -->
                            <a type="button" class="btn btn-outline-primary"
                                href="<?= base_url('admin/service/sub-categories') ?>">Back</a>
                        </div>
                        <!-- Vertical Form -->
                        <form class="row g-3" action="<?= base_url("admin/service/sub-categories/save") ?>" method="POST"
                            enctype="multipart/form-data">
                            <div class="col-12">
                               <div class="form-group">
                                    <select name="category_id" class="form-control" required>
                                        <option value="">Select Service Category</option>
                                        <?php foreach ($data as $category) : ?>
                                            <option value="<?= $category['id'] ?>" >
                                                <?= esc($category['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Service Name</label>
                                <input type="text" name="name" class="form-control" id="inputNanme4"
                                    placeholder="Enter Service Name" required>
                            </div>
                            <div class="col-12">
                                <label for="inputAddress" class="form-label">Upload Image</label>
                                <input type="file" name="image" class="form-control" id="imageInput" required>
                                <img id="imagePreview"
                                    src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg"
                                    alt="Selected Image" style="margin-top:10px; max-width:200px;">
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <!-- <button type="reset" class="btn btn-secondary">Reset</button> -->
                                <a type="reset" class="btn btn-secondary"
                                    href="<?= base_url('admin/service/sub-categories') ?>">Reset</a>
                            </div>
                        </form><!-- Vertical Form -->

                    </div>
                </div>
            </div>
        </div><!-- End Left side columns -->

    </section>

</main><!-- End #main -->
<?= $this->endSection() ?>