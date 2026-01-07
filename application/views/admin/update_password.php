<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
</head>

<body>
    <?php
    $CI = &get_instance();
    $CI->load->model('Admin_model');
    $admin_id = $CI->session->userdata('admin_id');
    $admin = $CI->Admin_model->get_admin_by_id($admin_id);
    ?>

    <?php
    $success = $this->session->flashdata('success');
    $error = $this->session->flashdata('error');

    if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>
    <!-- Content wrapper -->
    <div class="content-wrapper">

        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">


            <div class="row">
                <div class="col-md-12">

                    <!-- Change Password -->
                    <div class="card mb-6">
                        <h5 class="card-header">Change Password</h5>
                        <div class="card-body pt-1">
                            <form method="post" action="<?= base_url('Admin/update_password') ?>">
                                <div class="row">
                                    <div class="mb-5 col-md-6 form-password-toggle">
                                        <div class="mb-3">
                                            <div class="input-group input-group-merge">
                                                <input type="password"
                                                    name="currentPassword"
                                                    id="currentPassword"
                                                    class="form-control <?= form_error('currentPassword') ? 'is-invalid' : ''; ?>"
                                                    value="<?= set_value('currentPassword'); ?>"
                                                    placeholder="Current Password">
                                                <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                                            </div>
                                            <?php if (form_error('currentPassword')): ?>
                                                <div class="invalid-feedback d-block">
                                                    <?= form_error('currentPassword'); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>


                                    </div>

                                </div>
                                <div class="row mb-6">
                                    <div class="col-md-6">
                                        <div class="input-group input-group-merge">
                                            <input type="password"
                                                name="newPassword"
                                                class="form-control <?= form_error('newPassword') ? 'is-invalid' : ''; ?>"
                                                placeholder="New Password"
                                                value="<?= set_value('newPassword'); ?>">
                                            <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                                        </div>
                                        <?php if (form_error('newPassword')): ?>
                                            <div class="invalid-feedback d-block">
                                                <?= form_error('newPassword'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group input-group-merge">
                                            <input type="password"
                                                name="confirmPassword"
                                                class="form-control <?= form_error('confirmPassword') ? 'is-invalid' : ''; ?>"
                                                placeholder="Confirm New Password"
                                                value="<?= set_value('confirmPassword'); ?>">
                                            <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                                        </div>
                                        <?php if (form_error('confirmPassword')): ?>
                                            <div class="invalid-feedback d-block">
                                                <?= form_error('confirmPassword'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>


                                <h6 class="text-body">Password Requirements:</h6>
                                <ul class="ps-4 mb-0">
                                    <li class="mb-4">Minimum 6 characters long - the more, the better</li>
                                    <li class="mb-4">At least one lowercase character & At least one number</li>
                                </ul>
                                <div class="mt-6">
                                    <button type="submit" class="btn btn-primary me-3">Save changes</button>
                                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--/ Change Password -->


                </div>
            </div>


        </div>
        <!-- / Content -->


</body>

</html>
<?php $this->load->view('admin/footer'); ?>