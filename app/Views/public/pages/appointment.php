<?= $this->extend('public/layouts/master') ?>
<?= $this->section('pageTitle') ?>
Appointment
<?= $this->endSection() ?>
<?= $this->section('mainBody') ?>
<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <!-- <h1 class="font-dancing-script text-primary">Contact</h1> -->
            <h1 class="mb-5">Book an Appointment</h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <h3>Address</h3>
                                <!-- <input type="text" class="form-control" id="name" placeholder="Your Name"> -->
                                <!-- <label for="name">Address</label> -->
                                <p>Mollargate, Maheshtala, Kolkata 700142</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <!-- <input type="email" class="form-control" id="email" placeholder="Your Email">
                                <label for="email">Your Email</label> -->
                                <h3>Phone</h3>
                                <p>(+91)-8777401660</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <!-- <input type="text" class="form-control" id="subject" placeholder="Subject">
                                <label for="subject">Subject</label> -->
                                <h3>WhatsApp</h3>
                                <p>(+91)-8013309434</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <!-- <input type="date" class="form-control" id="subject" placeholder="Subject">
                                <label for="subject">Select a date</label> -->
                                <h3>Email</h3>
                                <p>mishkabeautisalon2@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <form action="<?= base_url('appointment-submit') ?>" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" value="<?= old('name') ?>" name="name"
                                        id="name" placeholder="Your Name" required>
                                    <label for="name">Your Name</label>
                                    <?= session('errors.name') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" value="<?= old('email') ?>" name="email"
                                        id="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>

                                    <?= session('errors.email') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" value="<?= old('phone') ?>" name="phone"
                                        id="phone" placeholder="Your Phone Number" required>
                                    <label for="subject">Phone Number</label>
                                    <?= session('errors.phone') ?? '' ?>

                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" value="<?= old('subject') ?>" name="subject"
                                        id="subject" placeholder="Subject" required>
                                    <label for="subject">Subject</label>

                                    <?= session('errors.subject') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="date" min="<?= date('Y-m-d') ?>" class="form-control"
                                        value="<?= old('date') ?>" name="date" id="subject" placeholder="" required>
                                    <label for="subject">Select a date</label>

                                    <?= session('errors.date') ?? '' ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="message" placeholder="Leave a message here"
                                        id="message" style="height: 150px" require><?= old('message') ?></textarea>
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
        <div class="row justify-content-center mt-3">
            <section class="map-section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <h2 class="text-center mb-5 mt-5" data-aos="fade-up"
                                style="font-size: 2.5rem; font-weight: 700;">Find Us Here</h2>
                            <div class="map-container" data-aos="zoom-in">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3685.745244313142!2d88.27081147529876!3d22.513739479533612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjLCsDMwJzQ5LjUiTiA4OMKwMTYnMjQuMiJF!5e0!3m2!1sen!2sin!4v1766056240773!5m2!1sen!2sin"
                                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </div>
    </div>
</div>

<!-- Contact End -->
<?= $this->endSection() ?>