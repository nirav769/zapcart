<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        /* Cart Image Fix */
        .cart-img {
            width: 100px !important;
            height: 100px !important;
            object-fit: cover !important;
            /* border-radius: 8px; */
            display: block;
        }

        /* Table alignment */
        .tp-cart-img {
            width: 80px;
            text-align: center;
        }

        .tp-cart-title,
        .tp-cart-price,
        .tp-cart-quantity,
        .tp-cart-action {
            vertical-align: middle !important;
        }

        /* Quantity buttons */
        .tp-product-quantity {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tp-cart-input {
            width: 50px;
            text-align: center;
            margin: 0 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }



        .tp-cart-minus:hover,
        .tp-cart-plus:hover {
            background: #ddd;
        }

        /* Remove button style */
        .tp-cart-action-btn {
            background: none;
            border: none;
            color: red;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>

<body>
    <main>

        <!-- breadcrumb area start -->
        <section class="breadcrumb__area include-bg pt-20 pb-10">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__content p-relative z-index-1">
                            <h4 class="">Shopping Cart</h4>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- cart area start -->
        <section class="tp-cart-area pb-120">
            <form action="<?= base_url('Cart/cart_update') ?>" method="post">
                <div class="container">
                    <div class="row">
                        <?php
                        $success = $this->session->flashdata('success');
                        $error = $this->session->flashdata('error');
                        if ($success) { ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <?= htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php }
                        if ($error) { ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <?php if (!empty($cart)) { ?>
                            <div class="col-xl-9 col-lg-8">
                                <div class="tp-cart-list mb-25 mr-30">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="tp-cart-header-product">Product</th>
                                                <th class="tp-cart-header-price">Price</th>
                                                <th class="tp-cart-header-quantity">Quantity</th>
                                                <th class="tp-cart-header-quantity">Remove</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php foreach ($cart as $citem) { ?>
                                                <tr>
                                                    <td class="tp-cart-img">
                                                        <a href="<?= base_url('product/' . $citem->slug) ?>">
                                                            <img src="<?= base_url('uploads/products/' . $citem->pro_image) ?>"
                                                                alt="<?= $citem->pro_name ?>"
                                                                class="cart-img">
                                                        </a>
                                                    </td>
                                                    <td class="tp-cart-title">
                                                        <a href="<?= base_url('product/' . $citem->slug) ?>">
                                                            <?= $citem->pro_name ?>
                                                        </a>
                                                    </td>
                                                    <td class="tp-cart-price">
                                                        <?php $total_price = $citem->pro_price * $citem->pro_qty; ?>
                                                        <span>₹ <?= number_format($total_price) ?></span>
                                                    </td>
                                                    <td class="tp-cart-quantity">
                                                        <div class="tp-product-quantity mt-10 mb-10">
                                                            <span class="tp-cart-minus">-</span>
                                                            <input class="tp-cart-input" type="text" readonly name="up_qty[]" value="<?= $citem->pro_qty ?>">
                                                            <span class="tp-cart-plus">+</span>
                                                        </div>
                                                    </td>
                                                    <td class="tp-cart-action">
                                                        <a href="<?= base_url('Cart/delete_product/' . $citem->pro_id) ?>" class="tp-cart-action-btn">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                        <input type="hidden" name="up_pro_id[]" value="<?= $citem->pro_id ?>">
                                                    </td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>


                                    </table>
                                </div>
                                <div class="tp-cart-bottom">
                                    <div class="row align-items-end">
                                        <div class="col-xl-6 col-md-8"></div>
                                        <div class="col-xl-5 col-md-3">
                                            <div class="tp-cart-update text-md-end">
                                                <button type="submit" class="tp-cart-update-btn">Update Cart</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Checkout Section -->
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="tp-cart-checkout-wrapper">
                                    <?php
                                    $target = 20000; // Free Delivery target
                                    $subtotal = $total['subtotal'];
                                    $remaining = $target - $subtotal;
                                    $progress = ($subtotal / $target) * 100;
                                    if ($progress > 100) $progress = 100;
                                    ?>

                                    <div class="free-delivery-box mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 18px; border-radius: 20px; overflow: hidden;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: <?= $progress ?>%;"
                                                    aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <span class="fw-semibold text-dark">₹<?= number_format($subtotal) ?></span>
                                        </div>

                                        <?php if ($subtotal >= $target) { ?>
                                            <div class="mt-1 text-success fw-semibold">
                                                <i class="bi bi-check-circle-fill"></i> Your order is eligible for FREE Delivery.
                                            </div>
                                        <?php } else { ?>
                                            <div class="mt-1">
                                                Add items worth <span class="text-danger fw-semibold">₹<?= number_format($remaining) ?></span> for
                                                <span href="#" class="text-primary fw-semibold">FREE</span> Delivery.
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="tp-cart-checkout-top d-flex align-items-center justify-content-between">
                                        <span class="tp-cart-checkout-top-title">Subtotal</span>
                                        <span class="tp-cart-checkout-top-price">₹<?= number_format($total['subtotal']) ?></span>
                                    </div>
                                    <div class="tp-cart-checkout-shipping">
                                        <div class="tp-cart-checkout-shipping-option-wrapper">
                                            <label style="display:flex; justify-content:space-between; width:100%; color:black;">
                                                <span>Shipping Charges:</span>
                                                <span>₹<?= number_format($total['delivery']) ?></span>
                                            </label>

                                            <?php if ($total['discount'] > 0) { ?>
                                                <label style="display:flex; justify-content:space-between; width:100%; color:black;">
                                                    <span>Discount (<?= $total['discount_percent'] ?>%):</span>
                                                    <span>- ₹<?= number_format($total['discount']) ?></span>
                                                </label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="tp-cart-checkout-total d-flex align-items-center justify-content-between">
                                        <span>Total</span>
                                        <span>₹<?= number_format($total['grandtotal']) ?></span>
                                    </div>
                                    <div class="tp-cart-checkout-proceed">
                                        <a href="<?= base_url('Checkout') ?>" class="tp-cart-checkout-btn w-100">Proceed to Checkout</a>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    <div class="alert alert-warning mb-0 d-flex flex-column align-items-center justify-content-center" role="alert">
                                        <strong>🛒 Your cart is empty!</strong>
                                        <a href="<?= base_url('shop') ?>" class="btn btn-sm btn-outline-primary mt-2">
                                            Continue Shopping
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>
                    </div>
                </div>
            </form>
        </section>
        <!-- cart area end -->

    </main>
</body>

</html>
<?php $this->load->view('front/footer'); ?>