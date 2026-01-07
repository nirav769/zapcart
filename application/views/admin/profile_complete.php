<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Complete</title>
</head>

<body>


    <div class="content-wrapper">

        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">


            <div class="row">
                <div class="col-md-12">

                    <div class="card mb-6">
                        <!-- Account -->
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="d-flex align-items-start align-items-sm-center gap-6">
                                    <img src="<?= !empty($admin->image) ? base_url('uploads/admins/' . $admin->image) : base_url(); ?>"
                                        alt="Admin" class="d-block w-px-100 h-px-100 rounded-4" id="uploadedAvatar" />

                                    <div class="button-wrapper">
                                        <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
                                            <span class="d-none d-sm-block">Upload new photo</span>
                                            <i class="ri-upload-2-line d-block d-sm-none"></i>
                                            <input type="file" id="upload" name="upload" class="account-file-input <?= isset($file_upload_error) && $file_upload_error ? 'is-invalid' : ''; ?>" hidden />
                                        </label>

                                        <?php if (isset($file_upload_error) && $file_upload_error): ?>
                                            <div class="text-danger"><?= $file_upload_error; ?></div>
                                        <?php endif; ?>



                                        <div>Allowed JPG, GIF or PNG. Max size of 800KB</div>
                                    </div>
                                </div>
                        </div>
                        <div class="card-body pt-0">

                            <div class="row mt-1 g-5">
                                <!-- First Name -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('first_name') ? 'is-invalid' : ''; ?>"
                                            type="text" id="firstName" name="first_name"
                                            value="<?= set_value('first_name', isset($admin->first_name) ? $admin->first_name : ''); ?>" />

                                        <label for="firstName">First Name</label>
                                        <div class="invalid-feed"><?= form_error('first_name'); ?></div>
                                    </div>
                                </div>

                                <!-- Last Name -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('last_name') ? 'is-invalid' : ''; ?>"
                                            type="text" id="lastName" name="last_name"
                                            value="<?= set_value('last_name', isset($admin->last_name) ? $admin->last_name : ''); ?>" />

                                        <label for="lastName">Last Name</label>
                                        <div class="invalid-feed"><?= form_error('last_name'); ?></div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>"
                                            type="email" id="email" name="email"
                                            value="<?= set_value('email', isset($admin->email) ? $admin->email : ''); ?>" />

                                        <label for="email">E-mail</label>
                                    </div>
                                </div>

                                <!-- Mobile Number -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('mobile_number') ? 'is-invalid' : ''; ?>"
                                            type="text" id="mobile_number" name="mobile_number"
                                            value="<?= set_value('mobile_number', isset($admin->mobile_number) ? $admin->mobile_number : ''); ?>" />

                                        <label for="mobile_number">Mobile Number</label>
                                    </div>
                                </div>

                                <!-- State -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('state') ? 'is-invalid' : ''; ?>"
                                            type="text" id="state" name="state"
                                            value="<?= set_value('state', isset($admin->state) ? $admin->state : ''); ?>" />

                                        <label for="state">State</label>
                                    </div>
                                </div>

                                <!-- City -->
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control <?= form_error('city') ? 'is-invalid' : ''; ?>"
                                            type="text" id="city" name="city"
                                            value="<?= set_value('city', isset($admin->city) ? $admin->city : ''); ?>" />

                                        <label for="city">City</label>
                                    </div>
                                </div>


                            </div>

                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                                <a href="<?= base_url('Admin/profile') ?>" class="btn btn-outline-secondary waves-effect">Cancel</a>

                            </div>
                            </form>

                        </div>
                        <!-- /Account -->
                    </div>

                </div>
            </div>


        </div>
        <!-- / Content -->




        <!-- Footer -->
        <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
                <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                    <div class="text-body mb-2 mb-md-0">
                        © <script>
                            document.write(new Date().getFullYear())
                        </script>, made with <span class="text-danger"><i class="tf-icons ri-heart-fill"></i></span> by <a href="https://pixinvent.com/" target="_blank" class="footer-link">Pixinvent</a>
                    </div>
                    <div class="d-none d-lg-inline-block">

                        <a href="https://themeforest.net/licenses/standard" class="footer-link me-4" target="_blank">License</a>
                        <a href="https://1.envato.market/pixinvent_portfolio" target="_blank" class="footer-link me-4">More Themes</a>

                        <a href="https://demos.pixinvent.com/materialize-html-admin-template/documentation/" target="_blank" class="footer-link me-4">Documentation</a>


                        <a href="https://pixinvent.ticksy.com/" target="_blank" class="footer-link d-none d-sm-inline-block">Support</a>

                    </div>
                </div>
            </div>
        </footer>
        <!-- / Footer -->


        <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
    </div>



    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>


    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>

    </div>
    <!-- / Layout wrapper -->



    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/popper/popper.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/js/bootstrap.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/select2/select2.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/tagify/tagify.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/%40form-validation/popular.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/%40form-validation/bootstrap5.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/%40form-validation/auto-focus.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/cleavejs/cleave.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <!-- Main JS -->
    <script src="<?php echo base_url(); ?>/assets/js/main.js"></script>


    <!-- Page JS -->
    <script src="<?php echo base_url(); ?>/assets/js/pages-account-settings-account.js"></script>



</body>


<!-- Mirrored from demos.pixinvent.com/materialize-html-admin-template/html/vertical-menu-template/pages-account-settings-account.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 02 Jul 2024 12:08:40 GMT -->

</html>

<!-- beautify ignore:end -->