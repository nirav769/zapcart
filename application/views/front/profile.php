<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <style>
        /* 🔹 Order Card Header */
        .card-header {
            font-size: 14px;
            background: #f7f7f7 !important;
            border-bottom: 1px solid #e0e0e0;
        }

        /* 🔹 Rounded Buttons */
        .btn.rounded-pill {
            font-size: 13px;
            font-weight: 500;
            padding: 4px 14px;
            border-width: 1px;
            transition: all 0.2s ease-in-out;
        }

        .btn.rounded-pill:hover {
            transform: translateY(-1px);
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* 🔹 Product Title */
        .card-body h6 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        /* 🔹 Product Price & Qty */
        .card-body p {
            font-size: 13px;
            margin-bottom: 0;
            color: #555;
        }

        /* 🔹 Order Status Colors */
        .status {
            font-weight: 600;
        }

        .status.confirmed {
            color: #fff;
            /* White text */
            background-color: #28a745;
            /* Bootstrap-style green */
            padding: 4px 10px;
            border-radius: 12px;
            /* Rounded pill shape */
            font-weight: bold;
            font-size: 14px;
            /* Green */
        }


        .status.pending {
            color: #fff;
            /* White text */
            background-color: #ff9800;
            /* Bootstrap-style green */
            padding: 4px 10px;
            border-radius: 12px;
            /* Rounded pill shape */
            font-weight: bold;
            font-size: 14px;
            /* Orange */
        }

        .status.cancelled {
            color: #fff;
            /* White text */
            background-color: #dc3545;
            /* Bootstrap-style green */
            padding: 4px 10px;
            border-radius: 12px;
            /* Rounded pill shape */
            font-weight: bold;
            font-size: 14px;
            /* Red */
        }

        .status.shipped {
            color: #fff;
            /* White text */
            background-color: #007bff;
            /* Bootstrap-style green */
            padding: 4px 10px;
            border-radius: 12px;
            /* Rounded pill shape */
            font-weight: bold;
            font-size: 14px;

            /* Blue */
        }

        .status.delivered {
            color: #fff;
            /* White text */
            background-color: #28a745;
            /* Bootstrap-style green */
            padding: 4px 10px;
            border-radius: 12px;
            /* Rounded pill shape */
            font-weight: bold;
            font-size: 14px;
        }

        /* 🔹 Tracking Progress Bar */
        .track {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            position: relative;
        }

        .track::before {
            content: "";
            position: absolute;
            top: 18px;
            left: 0;
            width: 100%;
            height: 4px;
            background: #dcdcdc;
            z-index: 0;
            border-radius: 4px;
        }

        /* 🔹 Dynamic Green Progress Fill */
        .track .progress-line {
            position: absolute;
            top: 18px;
            left: 0;
            height: 4px;
            background: #28a745;
            z-index: 1;
            border-radius: 4px;
            transition: width 0.4s ease;
        }

        /* 🔹 Step Items */
        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .step .icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dcdcdc;
            margin: auto;
            line-height: 36px;
            font-size: 16px;
            color: white;
            font-weight: bold;
        }

        .step.done .icon {
            background: #28a745;
            /* Green for completed */
        }

        .step.active .icon {
            background: #007bff;
            /* Blue for current */
        }

        .step span {
            font-size: 13px;
            display: block;
            margin-top: 6px;
            font-weight: 500;
        }

        .step small {
            display: block;
            font-size: 11px;
            color: #555;
            margin-top: 3px;
        }
    </style>


</head>

<body>
    <main>

        <!-- profile area start -->
        <section class="profile__area pt-120 pb-120">
            <div class="container">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="profile__inner p-relative">
                    <div class="profile__shape">
                        <img class="profile__shape-1" src="<?= base_url() ?>/assets_front/img/login/laptop.png" alt="">
                        <img class="profile__shape-2" src="<?= base_url() ?>/assets_front/img/login/man.png" alt="">
                        <img class="profile__shape-3" src="<?= base_url() ?>/assets_front/img/login/shape-1.png" alt="">
                        <img class="profile__shape-4" src="<?= base_url() ?>/assets_front/img/login/shape-2.png" alt="">
                        <img class="profile__shape-5" src="<?= base_url() ?>/assets_front/img/login/shape-3.png" alt="">
                        <img class="profile__shape-6" src="<?= base_url() ?>/assets_front/img/login/shape-4.png" alt="">
                    </div>
                    <div class="row">
                        <div class="col-xxl-4 col-lg-4">
                            <div class="profile__tab mr-40">
                                <nav>
                                    <div class="nav nav-tabs tp-tab-menu flex-column" id="profile-tab" role="tablist">
                                        <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><span><i class="fa-regular fa-user-pen"></i></span>Profile</button>
                                        <button class="nav-link" id="nav-information-tab" data-bs-toggle="tab" data-bs-target="#nav-information" type="button" role="tab" aria-controls="nav-information" aria-selected="false"><span><i class="fa-regular fa-circle-info"></i></span> Information</button>
                                        <button class="nav-link" id="nav-address-tab" data-bs-toggle="tab" data-bs-target="#nav-address" type="button" role="tab" aria-controls="nav-address" aria-selected="false"><span><i class="fa-light fa-location-dot"></i></span> Address </button>
                                        <button class="nav-link" id="nav-order-tab" data-bs-toggle="tab" data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order" aria-selected="false"><span><i class="fa-light fa-clipboard-list-check"></i></span> My Orders </button>
                                        <button class="nav-link" id="nav-password-tab" data-bs-toggle="tab" data-bs-target="#nav-password" type="button" role="tab" aria-controls="nav-password" aria-selected="false"><span><i class="fa-regular fa-lock"></i></span> Change Password</button>
                                        <span id="marker-vertical" class="tp-tab-line d-none d-sm-inline-block"></span>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xxl-8 col-lg-8">
                            <div class="profile__tab-content">
                                <div class="tab-content" id="profile-tabContent">
                                    <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                        <div class="profile__main">
                                            <div class="profile__main-top pb-80">
                                                <div class="row align-items-center">
                                                    <div class="col-md-6">
                                                        <div class="profile__main-inner d-flex flex-wrap align-items-center">

                                                            <div class="profile__main-thumb">
                                                                <img id="profile-image" src="<?= base_url('uploads/users/' . $user_info->user_image) ?>" alt="">
                                                                <div class="profile__main-thumb-edit">
                                                                    <?= form_open_multipart('User/update_image/' . $user_info->id); ?>
                                                                    <input id="profile-thumb-input" type="file" name="profile_image" onchange="this.form.submit()">
                                                                    <label for="profile-thumb-input"><i class="fa-light fa-camera"></i></label>
                                                                    <?= form_close(); ?>
                                                                </div>
                                                            </div>


                                                            <div class="profile__main-content">
                                                                <h4 class="profile__main-title mt-3 mb-3"> <i class="fa-solid fa-user"></i> Welcome, <?= $user_info->first_name . ' ' . $user_info->last_name ?></h4>
                                                            </div>
                                                            <div class="profile__main-content">
                                                                <h4 class="profile__main-title"><i class="fa-solid fa-envelope"></i> <?= $user_info->email ?></h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="profile__main-logout text-sm-end">
                                                            <a href="<?= base_url('User/logout') ?>" class="tp-logout-btn">Logout</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="tab-pane fade" id="nav-information" role="tabpanel" aria-labelledby="nav-information-tab">
                                        <div class="profile__info">
                                            <h3 class="profile__info-title">Personal Details</h3>
                                            <div class="profile__info-content">
                                                <form action="" method="post">
                                                    <div class="row">
                                                        <!-- First Name -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="first_name" placeholder="Enter your first name"
                                                                        value="<?= isset($user_info->first_name) ? $user_info->first_name : '' ?>">
                                                                    <span><i class="fa-regular fa-user"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Last Name -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="last_name" placeholder="Enter your last name"
                                                                        value="<?= isset($user_info->last_name) ? $user_info->last_name : '' ?>">
                                                                    <span><i class="fa-regular fa-user"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Email -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="email" name="email" placeholder="Enter your email"
                                                                        value="<?= isset($user_info->email) ? $user_info->email : '' ?>">
                                                                    <span><i class="fa-regular fa-envelope"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Phone -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="phone" placeholder="Enter your phone number"
                                                                        value="<?= isset($user_info->phone) ? $user_info->phone : '' ?>">
                                                                    <span><i class="fa-solid fa-phone"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- State -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="state" placeholder="Enter your state"
                                                                        value="<?= isset($user_info->state) ? $user_info->state : '' ?>">
                                                                    <span><i class="fa-solid fa-location-dot"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- City -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="city" placeholder="Enter your city"
                                                                        value="<?= isset($user_info->city) ? $user_info->city : '' ?>">
                                                                    <span><i class="fa-solid fa-city"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Pincode -->
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="pincode" placeholder="Enter your pincode"
                                                                        value="<?= isset($user_info->pincode) ? $user_info->pincode : '' ?>">
                                                                    <span><i class="fa-solid fa-mailbox"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Address -->
                                                        <div class="col-xxl-12">
                                                            <div class="profile__input-box">
                                                                <div class="profile__input">
                                                                    <input type="text" name="address" placeholder="Enter your address"
                                                                        value="<?= isset($user_info->address) ? $user_info->address : '' ?>">
                                                                    <span><i class="fa-solid fa-house"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Submit Button -->
                                                        <div class="col-xxl-12">
                                                            <div class="profile__btn">
                                                                <button type="submit" class="tp-btn">Update Profile</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>




                                    <div class="tab-pane fade" id="nav-password" role="tabpanel" aria-labelledby="nav-password-tab">
                                        <div class="profile__password">

                                            <!-- Update Password Form -->
                                            <form action="<?= base_url('user/update_password') ?>" method="post">
                                                <div class="row">

                                                    <!-- Old Password -->
                                                    <div class="col-xxl-12">
                                                        <div class="tp-profile-input-box">
                                                            <div class="tp-contact-input">
                                                                <input
                                                                    name="old_pass"
                                                                    id="old_pass"
                                                                    type="password"
                                                                    class="form-control <?= form_error('old_pass') ? 'is-invalid' : '' ?>"
                                                                    value="<?= set_value('old_pass') ?>">
                                                                <?php if (form_error('old_pass')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?= form_error('old_pass') ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="tp-profile-input-title">
                                                                <label for="old_pass">Old Password</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- New Password -->
                                                    <div class="col-xxl-6 col-md-6">
                                                        <div class="tp-profile-input-box">
                                                            <div class="tp-profile-input">
                                                                <input
                                                                    name="new_pass"
                                                                    id="new_pass"
                                                                    type="password"
                                                                    class="form-control <?= form_error('new_pass') ? 'is-invalid' : '' ?>"
                                                                    value="<?= set_value('new_pass') ?>">
                                                                <?php if (form_error('new_pass')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?= form_error('new_pass') ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="tp-profile-input-title">
                                                                <label for="new_pass">New Password</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Confirm Password -->
                                                    <div class="col-xxl-6 col-md-6">
                                                        <div class="tp-profile-input-box">
                                                            <div class="tp-profile-input">
                                                                <input
                                                                    name="con_new_pass"
                                                                    id="con_new_pass"
                                                                    type="password"
                                                                    class="form-control <?= form_error('con_new_pass') ? 'is-invalid' : '' ?>"
                                                                    value="<?= set_value('con_new_pass') ?>">
                                                                <?php if (form_error('con_new_pass')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?= form_error('con_new_pass') ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="tp-profile-input-title">
                                                                <label for="con_new_pass">Confirm Password</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Submit -->
                                                    <div class="col-xxl-6 col-md-6">
                                                        <div class="profile__btn">
                                                            <button type="submit" class="tp-btn mb-5">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>


                                            <!-- END Update Password Form -->

                                            <!-- Delete Account Form -->
                                            <div class="col-xxl-12 col-md-12 mt-4">
                                                <div class="profile__btn text-center">
                                                    <form action="<?= base_url('User/delete_account') ?>" method="post"
                                                        onsubmit="return confirm('⚠️ Are you sure you want to delete your account?');">

                                                        <input type="hidden" name="confirm_delete" value="DELETE">

                                                        <button type="submit" class="tp-btn tp-btn-danger w-100"
                                                            style="background:#dc3545; border-color:#dc3545;">
                                                            <i class="fa fa-trash me-2"></i> Delete My Account
                                                        </button>

                                                        <p class="mt-2 text-muted" style="font-size:14px;">
                                                            Once deleted, your account and data cannot be recovered.
                                                        </p>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- END Delete Account Form -->

                                        </div>
                                    </div>




                                    <div class="tab-pane fade" id="nav-address" role="tabpanel" aria-labelledby="nav-address-tab">
                                        <div class="profile__address">
                                            <div class="row">

                                                <div class="col-md-12">
                                                    <div class="profile__address-item d-sm-flex align-items-start">
                                                        <div class="profile__address-icon">
                                                            <span>
                                                                <svg viewBox="0 0 64 64">
                                                                    <g id="ad">
                                                                        <g>
                                                                            <path d="m50 49c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3zm0 4c-.551 0-1-.448-1-1s.449-1 1-1 1 .448 1 1-.449 1-1 1z" />
                                                                            <path d="m13 55c1.654 0 3-1.346 3-3s-1.346-3-3-3-3 1.346-3 3 1.346 3 3 3zm0-4c.551 0 1 .448 1 1s-.449 1-1 1-1-.448-1-1 .449-1 1-1z" />
                                                                            <path d="m62 47.278v-8.653c0-.612-.184-1.203-.533-1.708l-7.452-10.763c-.933-1.349-2.47-2.154-4.111-2.154h-7.61l1.742-3.049c1.285-1.731 1.963-3.788 1.963-5.951 0-5.514-4.486-10-10-10-1.791 0-3.547.479-5.081 1.385-.476.281-.633.895-.352 1.37s.893.632 1.37.353c1.225-.725 2.63-1.107 4.063-1.107 4.411 0 8 3.589 8 8 0 1.748-.554 3.408-1.601 4.802-.025.033-.048.068-.069.104l-6.331 11.078-6.33-11.077c-.021-.036-.044-.071-.069-.104-1.047-1.394-1.601-3.055-1.601-4.803 0-1.897.676-3.736 1.902-5.179.358-.42.307-1.052-.114-1.409-.421-.358-1.052-.308-1.41.114-1.534 1.803-2.379 4.103-2.379 6.474 0 1.781.467 3.486 1.346 5h-23.343c-1.654 0-3 1.346-3 3v27c0 1.654 1.346 3 3 3h2.08c.488 3.386 3.401 6 6.92 6s6.432-2.614 6.92-6h9.223c.552 0 1-.447 1-1s-.448-1-1-1h-9.223c-.488-3.386-3.401-6-6.92-6s-6.432 2.614-6.92 6h-2.08c-.551 0-1-.448-1-1v-9h26c.552 0 1-.447 1-1s-.448-1-1-1h-26v-16.001c0-.552.449-1 1-1h24.563l6.569 11.496c.178.312.509.504.868.504s.69-.192.868-.504l1.132-1.981v7.485h-5c-.552 0-1 .447-1 1s.448 1 1 1h5v10h-5.5c-.552 0-1 .447-1 1s.448 1 1 1h10.58c.488 3.386 3.401 6 6.92 6s6.432-2.614 6.92-6h4.08c1.103 0 2-.897 2-2v-2c0-.737-.405-1.375-1-1.722zm-49-.278c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5zm46.784-9h-15.784v-8h10.245zm-18.632-12h8.753c.984 0 1.906.483 2.466 1.293l.49.707h-8.86c-1.103 0-2 .897-2 2v8c0 1.103.897 2 2 2h16v7h-5.111c-1.263-1.235-2.988-2-4.889-2s-3.627.765-4.889 2h-5.111v-18.985l1.152-2.015zm-1.152 23h3.685c-.297.622-.503 1.294-.605 2h-3.08zm10 8c-2.757 0-5-2.243-5-5s2.243-5 5-5 5 2.243 5 5-2.243 5-5 5zm11-6h-4.08c-.102-.706-.308-1.378-.605-2h4.685z" />
                                                                            <path d="m36 21c3.309 0 6-2.691 6-6s-2.691-6-6-6-6 2.691-6 6 2.691 6 6 6zm0-10c2.206 0 4 1.794 4 4s-1.794 4-4 4-4-1.794-4-4 1.794-4 4-4z" />
                                                                            <path d="m43 43h4c.552 0 1-.447 1-1s-.448-1-1-1h-4c-.552 0-1 .447-1 1s.448 1 1 1z" />
                                                                        </g>
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                        <div class="profile__address-content">
                                                            <h3 class="profile__address-title">Shipping Address</h3>
                                                            <p><span>Street :</span><?= $user_info->address ?></p>
                                                            <p><span>State :</span><?= $user_info->state ?></p>
                                                            <p><span>City :</span><?= $user_info->city ?></p>
                                                            <p>
                                                                <span>Phone number :</span>
                                                                <?php if ($user_info->phone) { ?>
                                                                    +91 <?= substr($user_info->phone, 0, 5) . ' ' . substr($user_info->phone, 5); ?>
                                                                <?php } ?>
                                                            </p>

                                                            <p><span>Pin code :</span><?= $user_info->pincode ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="tab-pane fade" id="nav-order" role="tabpanel" aria-labelledby="nav-order-tab">
                                        <?php if (!empty($orders)): ?>
                                            <?php foreach ($orders as $order): ?>
                                                <div class="card mb-4 shadow-sm">
                                                    <!-- 🔹 Order Header -->
                                                    <div class="card-header d-flex justify-content-between align-items-center">
                                                        <!-- LEFT SIDE -->
                                                        <div>
                                                            <strong>Order Placed:</strong> <?= $order->order_date; ?><br>
                                                            <?php if ($order->order_status < 3) { ?>
                                                                <strong>Expected Delivery:</strong> <?= $order->delivery_date; ?><br>
                                                            <?php } ?>


                                                            <strong>Total:</strong> ₹<?= number_format($order->total); ?>
                                                        </div>

                                                        <!-- RIGHT SIDE -->
                                                        <div class="text-end">
                                                            <strong>Order #<?= $order->order_id; ?></strong><br>
                                                            <span class="status 
    <?= $order->order_status == 1 ? 'confirmed' : ($order->order_status == 2 ? 'shipped' : ($order->order_status == 3 ? 'delivered' : ($order->order_status == 0 ? 'pending' : 'cancelled'))); ?>">

                                                                <?php if ($order->order_status == 3): ?>
                                                                    Delivered on <?= $order->delivery_date; ?>
                                                                <?php elseif ($order->order_status == 1): ?>
                                                                    Confirmed
                                                                <?php elseif ($order->order_status == 2): ?>
                                                                    Shipped
                                                                <?php elseif ($order->order_status == 0): ?>
                                                                    Pending
                                                                <?php else: ?>
                                                                    Cancelled
                                                                <?php endif; ?>
                                                            </span>

                                                            <br>

                                                            <!-- 🔹 Invoice & Track Buttons -->
                                                            <a href="<?= base_url('Order/invoice/' . $order->order_id); ?>"
                                                                class="btn btn-outline-primary btn-sm rounded-pill mt-1">
                                                                Invoice
                                                            </a>

                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#trackModal<?= $order->order_id; ?>"
                                                                class="btn btn-outline-secondary btn-sm rounded-pill mt-1">
                                                                Track
                                                            </a>
                                                        </div>
                                                    </div>



                                                    <!-- 🔹 Order Items -->
                                                    <div class="card-body">
                                                        <?php foreach ($order->items as $item): ?>
                                                            <div class="row mb-3">
                                                                <div class="col-md-2">
                                                                    <img src="<?= base_url('uploads/products/' . $item->pro_image); ?>"
                                                                        alt="<?= $item->pro_name; ?>"
                                                                        class="img-fluid" style="max-height:100px;">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h6><?= $item->pro_name; ?></h6>
                                                                    <p>Qty: <?= $item->pro_qty; ?> | Price: ₹<?= number_format($item->pro_price); ?> </p>
                                                                </div>

                                                            </div>
                                                            <hr>
                                                        <?php endforeach; ?>
                                                    </div>

                                                </div>


                                                <!-- 🔹 Tracking Modal -->
                                                <div class="modal fade" id="trackModal<?= $order->order_id; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                                        <div class="modal-content p-4">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Tracking Order #<?= $order->order_id; ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">

                                                                <?php
                                                                // calculate progress %
                                                                $progress = 0;
                                                                if ($order->order_status == 1) $progress = 33;
                                                                if ($order->order_status == 2) $progress = 66;
                                                                if ($order->order_status == 3) $progress = 100;
                                                                ?>

                                                                <div class="track">
                                                                    <!-- Green progress line -->
                                                                    <div class="progress-line" style="width: <?= $progress; ?>%;"></div>

                                                                    <!-- Placed -->
                                                                    <div class="step done">
                                                                        <div class="icon">🛒</div>
                                                                        <span>Placed</span>
                                                                        <small><?= $order->order_date; ?></small>
                                                                    </div>

                                                                    <!-- Confirmed -->
                                                                    <div class="step <?= ($order->order_status >= 1 ? 'done' : '') ?>">
                                                                        <div class="icon">✅</div>
                                                                        <span>Confirmed</span>
                                                                        <small><?= !empty($order->confirmed_on) ? $order->confirmed_on : ''; ?></small>
                                                                    </div>

                                                                    <!-- Shipped -->
                                                                    <div class="step <?= ($order->order_status >= 2 ? 'done' : '') ?>">
                                                                        <div class="icon">🚚</div>
                                                                        <span>Shipped</span>
                                                                        <small><?= !empty($order->shipped_on) ? $order->shipped_on : ''; ?></small>
                                                                    </div>

                                                                    <!-- Delivered -->
                                                                    <div class="step <?= ($order->order_status >= 3 ? 'done' : '') ?>">
                                                                        <div class="icon">📦</div>
                                                                        <span>Delivered</span>
                                                                        <small><?= !empty($order->delivered_on) ? $order->delivered_on : $order->delivery_date; ?></small>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p>No orders found.</p>
                                        <?php endif; ?>
                                    </div>






                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- profile area end -->

    </main>
    <script>
        document.getElementById('profile-thumb-input').addEventListener('change', function() {
            var formData = new FormData();
            formData.append('profile_image', this.files[0]);

            fetch("<?= base_url('User/user_image_update') ?>", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        // ✅ Alert message hataavi ne direct image replace
                        document.getElementById('profile-image').src = "<?= base_url('uploads/users/') ?>" + data.file_name;
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(err => console.error(err));
        });
    </script>
</body>

</html>
<?php $this->load->view('front/footer'); ?>