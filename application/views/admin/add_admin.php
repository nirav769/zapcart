<!DOCTYPE html>
<!-- =========================================================
* Materialize - Material Design HTML Admin Template | v1.0.0
==============================================================

* Product Page: https://1.envato.market/materialize_admin
* Created by: Pixinvent
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright Pixinvent (https://pixinvent.com)

=========================================================
 -->
<!-- beautify ignore:start -->


<html lang="en" class="light-style layout-wide  customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="<?= base_url(); ?>/assets/" data-template="vertical-menu-template" data-style="light">


<!-- Mirrored from demos.pixinvent.com/materialize-html-admin-template/html/vertical-menu-template/auth-register-basic.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 02 Jul 2024 12:08:50 GMT -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Registration</title>

    <meta name="description" content="Materialize – is the most developer friendly &amp; highly customizable Admin Dashboard Template." />
    <meta name="keywords" content="dashboard, material, material design, bootstrap 5 dashboard, bootstrap 5 design, bootstrap 5">
    <!-- Canonical SEO -->
    <link rel="canonical" href="https://1.envato.market/materialize_admin">


    <!-- ? PROD Only: Google Tag Manager (Default ThemeSelection: GTM-5DDHKGP, PixInvent: GTM-5J3LMKC) -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                '../../../../www.googletagmanager.com/gtm5445.html?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5J3LMKC');
    </script>
    <!-- End Google Tag Manager -->

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/img/logo/ZapCart_Icon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;ampdisplay=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/fonts/remixicon/remixicon.css" />
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/fonts/flag-icons.css" />

    <!-- Menu waves for no-customizer fix -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/libs/node-waves/node-waves.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/libs/typeahead-js/typeahead.css" />
    <!-- Vendor -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/libs/%40form-validation/form-validation.css" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/vendor/css/pages/page-auth.css">

    <!-- Helpers -->
    <script src="<?= base_url(); ?>/assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="<?= base_url(); ?>/assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?= base_url(); ?>/assets/js/config.js"></script>

</head>

<body>

    <?php
    $error = $this->session->flashdata('error');

    if ($error) { ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?> </div>
    <?php } ?>
    <!-- ?PROD Only: Google Tag Manager (noscript) (Default ThemeSelection: GTM-5DDHKGP, PixInvent: GTM-5J3LMKC) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5J3LMKC" height="0" width="0" style="display: none; visibility: hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Content -->

    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y p-4 p-sm-0">
            <div class="authentication-inner py-6">

                <!-- Register Card -->
                <div class="card p-md-7 p-1">

                    <div class="card-body mt-1">
                        <h4 class="mb-1">Journey starts here</h4>
                        <p class="mb-5">Make your Site management easy and fun!</p>

                        <form action="<?= base_url('Auth/add_admin') ?>" method="post" enctype="multipart/form-data">
                            <div class="form-floating form-floating-outline mb-5">
                                <input type="text" class="form-control <?= form_error('first_name') ? 'is-invalid' : ''; ?>" name="first_name" id="first_name" placeholder="Enter first name" value="<?= set_value('first_name'); ?>" autofocus>
                                <label for="username">First Name</label>
                                <div class="invalid-feedback"><?= form_error('first_name'); ?></div>
                            </div>

                            <div class="form-floating form-floating-outline mb-5">
                                <input type="text" class="form-control <?= form_error('last_name') ? 'is-invalid' : ''; ?>" name="last_name" id="last_name" placeholder="Enter last name" value="<?= set_value('last_name'); ?>">
                                <label for="username">Last Name</label>
                                <div class="invalid-feedback"><?= form_error('last_name'); ?></div>
                            </div>

                            <div class="form-floating form-floating-outline mb-5">
                                <input type="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" name="email" id="email" placeholder="Enter email" value="<?= set_value('email'); ?>">
                                <label for="email">Email</label>
                                <div class="invalid-feedback"><?= form_error('email'); ?></div>
                            </div>


                            <div class="mb-5 form-password-toggle">
                                <div class="input-group input-group-merge">
                                    <div class="form-floating form-floating-outline">
                                        <input
                                            type="password"
                                            class="form-control <?= form_error('password') ? 'is-invalid' : ''; ?>"
                                            name="password"
                                            id="password"
                                            placeholder="Enter password"
                                            value="<?= set_value('password'); ?>">
                                        <label for="password">Password</label>
                                    </div>
                                    <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                                </div>
                                <?php if (form_error('password')): ?>
                                    <div class="invalid-feedback d-block">
                                        <?= form_error('password'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>


                            <button class="btn btn-primary d-grid w-100">
                                Sign up
                            </button>
                        </form>

                        <p class="text-center">
                            <span>Already have an account?</span>
                            <a href=" <?= base_url('Auth/login') ?>">
                                <span>Sign in instead</span>
                            </a>
                        </p>


                    </div>
                </div>
                <!-- Register Card -->
                <img alt="mask" src="<?= base_url(); ?>/assets/img/illustrations/auth-basic-register-mask-light.png" class="authentication-image d-none d-lg-block" data-app-light-img="illustrations/auth-basic-register-mask-light.png" data-app-dark-img="illustrations/auth-basic-register-mask-dark.html" />
            </div>
        </div>
    </div>

    <!-- / Content -->




    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="<?= base_url(); ?>/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/popper/popper.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/js/bootstrap.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?= base_url(); ?>/assets/vendor/libs/%40form-validation/popular.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/%40form-validation/bootstrap5.js"></script>
    <script src="<?= base_url(); ?>/assets/vendor/libs/%40form-validation/auto-focus.js"></script>

    <!-- Main JS -->
    <script src="<?= base_url(); ?>/assets/js/main.js"></script>


    <!-- Page JS -->
    <script src="<?= base_url(); ?>/assets/js/pages-auth.js"></script>

</body>


<!-- Mirrored from demos.pixinvent.com/materialize-html-admin-template/html/vertical-menu-template/auth-register-basic.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 02 Jul 2024 12:08:50 GMT -->

</html>

<!-- beautify ignore:end -->