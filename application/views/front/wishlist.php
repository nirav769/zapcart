<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
</head>

<body>
    <main>
        <!-- breadcrumb area start -->
        <section class="breadcrumb__area include-bg pt-20 pb-20">
            <div class="container">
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

                <div class="row">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__content p-relative z-index-1">
                            <h3 class="breadcrumb__title">Wishlist</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- wishlist area start -->
        <section class="tp-cart-area pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="tp-cart-list mb-45 mr-30">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th colspan="2" class="tp-cart-header-product">Product</th>
                                        <th class="tp-cart-header-price">Price</th>
                                        <th>Add to Cart</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($wishlist)) : ?>
                                        <?php foreach ($wishlist as $item) : ?>
                                            <tr>
                                                <!-- image -->
                                                <td class="tp-cart-img">
                                                    <a href="<?= base_url('product/' . $item->slug) ?>">
                                                        <img src="<?= base_url('uploads/products/' . $item->pro_image) ?>" alt="<?= $item->pro_name ?>">
                                                    </a>
                                                </td>
                                                <!-- title -->
                                                <td class="tp-cart-title">
                                                    <a href="<?= base_url('product/' . $item->slug) ?>">
                                                        <?= $item->pro_name ?>
                                                    </a>
                                                </td>
                                                <!-- price -->
                                                <td class="tp-cart-price">
                                                    <span>₹<?= number_format($item->pro_price) ?></span>
                                                </td>
                                                <!-- add to cart -->
                                                <td class="tp-cart-add-to-cart">
                                                    <form method="post" action="<?= base_url('Cart/add_to_cart') ?>">
                                                        <input type="hidden" name="pro_id" value="<?= $item->pro_id ?>">
                                                        <input type="hidden" name="pro_qty" value="1">
                                                        <button type="submit" class="tp-btn tp-btn-2 tp-btn-blue">Add To Cart</button>
                                                    </form>


                                                </td>
                                                <!-- action -->
                                                <td class="tp-cart-action">
                                                    <a href="<?= base_url('Wishlist/remove/' . $item->pro_id) ?>"
                                                        class="tp-cart-action-btn"
                                                        onclick="return confirm('Are you sure you want to remove this item?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>

                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No products in your wishlist</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="tp-cart-bottom">
                            <div class="row align-items-end">
                                <div class="col-xl-6 col-md-4">
                                    <div class="tp-cart-update">
                                        <?php if (!empty($wishlist) && count($wishlist) > 0): ?>
                                            <!-- Wishlist has items -->
                                            <a href="<?= base_url('Cart') ?>" class="tp-cart-update-btn">Go To Cart</a>
                                        <?php else: ?>
                                            <!-- Wishlist empty -->
                                            <a href="<?= base_url('Shop') ?>" class="tp-cart-update-btn">Back To Shopping</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>
        <!-- wishlist area end -->

    </main>
</body>

</html>
<?php $this->load->view('front/footer'); ?>