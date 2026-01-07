<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        .text-danger {
            font-size: 14px;
            display: block;
            margin-top: 5px;
        }

        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <main>

        <!-- breadcrumb area start -->
        <section class="breadcrumb__area include-bg text-center pt-25 pb-30">
            <div class="container">
                <h3 class="breadcrumb__title">Keep In Touch with Us</h3>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- contact area start -->
        <section class="tp-contact-area pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-8">
                        <div class="tp-contact-wrapper">
                            <h3 class="tp-contact-title">Send A Message</h3>

                            <!-- Flash messages -->
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?= $this->session->flashdata('success'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <div class="tp-contact-form">
                                <form action="<?= base_url('contact/send') ?>" method="POST">

                                    <!-- Name -->
                                    <div class="tp-contact-input-box">
                                        <div class="tp-contact-input">
                                            <input
                                                name="name"
                                                id="name"
                                                type="text"
                                                class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>"
                                                value="<?= set_value('name'); ?>">
                                        </div>
                                        <div class="tp-contact-input-title"><label for="name">Your Name</label></div>
                                        <div class="invalid-feedback"><?= form_error('name'); ?></div>
                                    </div>

                                    <!-- Email -->
                                    <div class="tp-contact-input-box">
                                        <div class="tp-contact-input">
                                            <input
                                                name="email"
                                                id="email"
                                                type="email"
                                                class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>"
                                                value="<?= set_value('email'); ?>">
                                        </div>
                                        <div class="tp-contact-input-title"><label for="email">Your Email</label></div>
                                        <div class="invalid-feedback"><?= form_error('email'); ?></div>
                                    </div>

                                    <!-- Subject -->
                                    <div class="tp-contact-input-box">
                                        <div class="tp-contact-input">
                                            <input
                                                name="subject"
                                                id="subject"
                                                type="text"
                                                class="form-control <?= form_error('subject') ? 'is-invalid' : '' ?>"
                                                value="<?= set_value('subject'); ?>">
                                        </div>
                                        <div class="tp-contact-input-title"><label for="subject">Subject</label></div>
                                        <div class="invalid-feedback"><?= form_error('subject'); ?></div>
                                    </div>

                                    <!-- Message -->
                                    <div class="tp-contact-input-box">
                                        <div class="tp-contact-input">
                                            <textarea
                                                id="message"
                                                name="message"
                                                class="form-control <?= form_error('message') ? 'is-invalid' : '' ?>"><?= set_value('message'); ?></textarea>
                                        </div>
                                        <div class="tp-contact-input-title"><label for="message">Your Message</label></div>
                                        <div class="invalid-feedback"><?= form_error('message'); ?></div>
                                    </div>

                                    <div class="tp-contact-btn mt-3">
                                        <button type="submit">Send Message</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="tp-contact-info-wrapper">
                            <p><b>Email:</b> service@zapcart.com</p>
                            <p><b>Address:</b> Shop No. 12, Shreeji Arcade, Near Iskon Temple, S.G. Highway, Ahmedabad – 380015, Gujarat</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact area end -->

    </main>
</body>

</html>
<?php $this->load->view('front/footer'); ?>