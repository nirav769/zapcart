<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <style>
        .tp-checkout-bill-area,
        .tp-checkout-place {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .tp-checkout-input label span {
            color: red;
        }

        .tp-order-info-list-subtotal span:last-child {
            color: #007bff;
            font-weight: 600;
        }

        .tp-order-info-list-discount span:last-child {
            color: #e5182c;
            font-weight: 600;
        }

        .tp-order-info-list-shipping span:last-child {
            color: #e5182c;
            font-weight: 600;
        }

        .tp-order-info-list-total span:last-child {
            color: #28a745;
            font-weight: 700 !important;
            font-size: 18px;
        }

        .order-qty {
            font-size: 13px;
            color: #6c757d;
            display: block;
            margin-top: 2px;
        }

        .tp-order-info-list-save {
            border-top: 2px dashed #ccc;
            margin-top: 10px;
            padding-top: 8px;
            text-align: center;
        }

        .tp-order-info-list-save .save-text {
            color: #28a745;
            font-size: 16px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <main>
        <!-- breadcrumb -->
        <section class="breadcrumb__area include-bg pt-95 pb-50" data-bg-color="#EFF1F5">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__content p-relative z-index-1">
                            <h3 class="breadcrumb__title">Checkout</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- checkout -->
        <section class="tp-checkout-area pb-120" data-bg-color="#EFF1F5">
            <div class="container">
                <form method="post" action="<?= base_url('Order/place_order') ?>">
                    <div class="row g-4">
                        <!-- Billing Details -->
                        <div class="col-lg-7">
                            <div class="tp-checkout-bill-area">
                                <h3 class="tp-checkout-bill-title">Billing Details</h3>
                                <div class="tp-checkout-bill-form">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="tp-checkout-input">
                                                <label>First Name <span>*</span></label>
                                                <input type="text" name="first_name"
                                                    value="<?= set_value('first_name', $user->first_name ?? '') ?>"
                                                    class="form-control <?= form_error('first_name') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('first_name'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="tp-checkout-input">
                                                <label>Last Name <span>*</span></label>
                                                <input type="text" name="last_name"
                                                    value="<?= set_value('last_name', $user->last_name ?? '') ?>"
                                                    class="form-control <?= form_error('last_name') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('last_name'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Street Address</label>
                                                <input type="text" name="address"
                                                    value="<?= set_value('address', $user->address ?? '') ?>"
                                                    class="form-control <?= form_error('address') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('address'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Town / City</label>
                                                <input type="text" name="city"
                                                    value="<?= set_value('city', $user->city ?? '') ?>"
                                                    class="form-control <?= form_error('city') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('city'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="tp-checkout-input">
                                                <label>State</label>
                                                <input type="text" name="state"
                                                    value="<?= set_value('state', $user->state ?? '') ?>"
                                                    class="form-control <?= form_error('state') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('state'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="tp-checkout-input">
                                                <label>Postcode ZIP</label>
                                                <input type="text" name="pincode"
                                                    value="<?= set_value('pincode', $user->pincode ?? '') ?>"
                                                    class="form-control <?= form_error('pincode') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('pincode'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Phone <span>*</span></label>
                                                <input type="text" name="phone"
                                                    value="<?= set_value('phone', $user->phone ?? '') ?>"
                                                    class="form-control <?= form_error('phone') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('phone'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="tp-checkout-input">
                                                <label>Email address <span>*</span></label>
                                                <input type="email" name="email"
                                                    value="<?= set_value('email', $user->email ?? '') ?>"
                                                    class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>">
                                                <div class="invalid-feedback"><?= form_error('email'); ?></div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your Order -->
                        <div class="col-lg-5">
                            <div class="tp-checkout-place">
                                <h3 class="tp-checkout-place-title">Your Order</h3>

                                <div class="tp-order-info-list">
                                    <ul>
                                        <li class="tp-order-info-list-header d-flex justify-content-between">
                                            <h4>Product</h4>
                                            <h4>Total</h4>
                                        </li>

                                        <?php if (!empty($cart_items)): ?>
                                            <?php foreach ($cart_items as $item): ?>
                                                <li class="tp-order-info-list-desc d-flex justify-content-between">
                                                    <div>
                                                        <p><?= $item->pro_name ?></p>
                                                        <span class="order-qty">Qty: <?= $item->pro_qty ?></span>
                                                    </div>
                                                    <span>₹<?= number_format($item->pro_price * $item->pro_qty); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li>
                                                <p>No products in cart</p>
                                            </li>
                                        <?php endif; ?>

                                        <li class="tp-order-info-list-subtotal d-flex justify-content-between">
                                            <span>Subtotal</span>
                                            <span>₹<?= number_format($cart_total['subtotal']); ?></span>
                                        </li>

                                        <?php if ($cart_total['discount'] > 0): ?>
                                            <li class="tp-order-info-list-discount d-flex justify-content-between">
                                                <span>Discount (<?= $cart_total['discount_percent']; ?>%)</span>
                                                <span>- ₹<?= number_format($cart_total['discount']); ?></span>
                                            </li>
                                        <?php endif; ?>

                                        <li class="tp-order-info-list-shipping d-flex justify-content-between">
                                            <span>Shipping</span>
                                            <span>₹<?= number_format($cart_total['delivery']); ?></span>
                                        </li>

                                        <li class="tp-order-info-list-total d-flex justify-content-between">
                                            <span>Total</span>
                                            <span><strong>₹<?= number_format($cart_total['grandtotal']); ?></strong></span>
                                        </li>

                                        <?php if ($cart_total['discount'] > 0): ?>
                                            <li class="tp-order-info-list-save">
                                                <span class="save-text">
                                                    🎉 You will save <strong>₹<?= number_format($cart_total['discount']); ?></strong> on this order
                                                </span>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>

                                <div class="tp-checkout-payment">
                                    <div class="tp-checkout-payment-item">
                                        <input type="radio" id="cod" name="payment" value="Cash on Delivery" checked>
                                        <label for="cod">Cash on Delivery</label>
                                    </div>
                                </div>

                                <div class="tp-checkout-btn-wrapper mt-3">
                                    <button type="submit" class="tp-checkout-btn w-100 btn btn-primary">Place Order</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </section>

    </main>
</body>

</html>
<?php $this->load->view('front/footer'); ?>