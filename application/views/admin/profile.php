<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

</head>

<body>
    <?php
    $CI = &get_instance();
    $CI->load->model('Admin_model');
    $admin_id = $CI->session->userdata('admin_id');
    $admin = $CI->Admin_model->get_admin_by_id($admin_id);
    ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-6">
                        <!-- <div class="user-profile-header-banner">
                            <img src="../../assets/img/pages/profile-banner.png" alt="Banner image" class="rounded-top">
                        </div> -->
                        <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center ms-3">
                            <div class="d-flex align-items-center">
                                <img src="<?= base_url('uploads/admins/' . $admin->image); ?>"
                                    width="130px"
                                    height="130px"
                                    alt="Admin image"
                                    class="rounded-4 user-profile-img" />
                            </div>

                            <div class="flex-grow-1 mt-4 mt-sm-12">
                                <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-6">
                                    <div class="user-profile-info">
                                        <h4 class="mb-2">
                                            <?= $admin->first_name . ' ' . $admin->last_name; ?>
                                        </h4>

                                        <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4">

                                            <li class="list-inline-item">
                                                <i class='ri-map-pin-line me-2 ri-24px'></i><span class="fw-medium"><?= $admin->city; ?></span>
                                            </li>
                                            <li class="list-inline-item">
                                                <i class='ri-calendar-line me-2 ri-24px'></i>
                                                <span class="fw-medium">
                                                    Joined <?= date('M Y', strtotime($admin->added_on)); ?>
                                                </span>
                                            </li>
                                            <li class="list-inline-item">

                                                <?php if (!empty($admin->updated_on) && $admin->updated_on != '0000-00-00'): ?>
                                                    <i class="ri-calendar-2-fill me-2 ri-24px"></i>
                                                    <span class="fw-medium">
                                                        Last Updated <?= date('M Y', strtotime($admin->updated_on)); ?>
                                                    </span>
                                                <?php endif; ?>

                                            </li>
                                        </ul>
                                    </div>
                                    <a href="<?= base_url('Admin/profile_complete') ?>" class="btn btn-primary">
                                        <i class='ri-user-follow-line ri-16px me-2'></i>Complete Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Header -->
            <!-- User Profile Content -->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <!-- About User -->
                    <div class="card mb-6">
                        <div class="card-body">
                            <small class="card-text text-uppercase text-muted small">About</small>
                            <ul class="list-unstyled my-3 py-1 ">
                                <li class="d-flex align-items-center mb-4"><i class="ri-user-3-line ri-24px"></i><span class="fw-medium mx-2">Full Name:</span> <span><?= $admin->first_name . ' ' . $admin->last_name; ?></span></li>
                                <li class="d-flex align-items-center mb-4"><i class="ri-check-line ri-24px"></i><span class="fw-medium mx-2">Status:</span><span><?= ($admin->status == 1) ? 'Active' : 'Inactive'; ?></span></li>
                                <li class="d-flex align-items-center mb-4"><i class="ri-star-smile-line ri-24px"></i><span class="fw-medium mx-2">Role:</span> <span><?= $admin->role; ?></span></li>
                                <li class="d-flex align-items-center mb-4"><i class="ri-flag-2-line ri-24px"></i><span class="fw-medium mx-2">State:</span> <span><?= $admin->state; ?></span></li>
                            </ul>
                            <small class="card-text text-uppercase text-muted small">Contacts</small>
                            <ul class="list-unstyled my-3 py-1">
                                <li class="d-flex align-items-center mb-4"><i class="ri-phone-line ri-24px"></i><span class="fw-medium mx-2">Contact:</span> <span>+91 <?= $admin->mobile_number; ?></span></li>
                                <li class="d-flex align-items-center mb-2"><i class="ri-mail-open-line ri-24px"></i><span class="fw-medium mx-2">Email:</span> <span><?= $admin->email; ?></span></li>
                            </ul>

                        </div>
                    </div>
                    <!--/ About User -->
                    <div class="card">
                        <h5 class="card-header mb-1">Delete Account</h5>
                        <div class="card-body">
                            <div class="mb-6 col-12 mb-0">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading mb-1">Are you sure you want to delete your account?</h6>
                                    <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                                </div>
                            </div>
                            <form method="post" action="<?= base_url('Admin/delete_account') ?>">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="accountConfirm" name="accountConfirm">
                                    <label class="form-check-label" for="accountConfirm">
                                        I confirm that I want to delete my account
                                    </label>
                                </div>

                                <button type="submit" id="deactivateBtn" class="btn btn-danger" disabled>
                                    Delete Account
                                </button>
                            </form>

                            <script>
                                // Enable button only when checkbox is checked
                                document.getElementById('accountConfirm').addEventListener('change', function() {
                                    document.getElementById('deactivateBtn').disabled = !this.checked;
                                });
                            </script>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
<?php $this->load->view('admin/footer'); ?>