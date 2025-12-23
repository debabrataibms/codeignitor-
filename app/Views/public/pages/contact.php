<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
Contact Us
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary">Contact</h1>
            <h1 class="mb-5">Have Any Query? Contact Us</h1>
        </div>
        <div class="row justify-content-center">
          
            <div class="col-lg-7">
                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <form action="<?= base_url('contact-submit') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" value="<?= old('name') ?>" name="name" id="name" placeholder="Your Name" required>
                                    <label for="name">Your Name</label>
                                   <?= session('errors.name') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" value="<?= old('email') ?>" name="email" id="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>
                                    
                                    <?= session('errors.email') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" value="<?= old('phone') ?>" name="phone" id="phone" placeholder="Your Phone Number" required>
                                    <label for="subject">Phone Number</label>
                                    <?= session('errors.phone') ?? '' ?>
                                    
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" value="<?= old('subject') ?>" name="subject" id="subject" placeholder="Subject" required>
                                    <label for="subject">Subject</label>
                                   
                                    <?= session('errors.subject') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" required name="message" placeholder="Leave a message here" id="message"
                                        style="height: 150px"><?= old('message') ?></textarea>
                                    <label for="message">Message</label>
                                    
                                    <?= session('errors.message') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3 ms-0" type="submit">SEND MESSAGE</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
<?= $this->endSection() ?>