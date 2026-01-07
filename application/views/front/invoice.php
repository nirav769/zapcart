<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= isset($order->order_id) ? htmlspecialchars($order->order_id) : ''; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url() ?>/assets_front/img/logo/ZapCart_Icon.png">
</head>

<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h2 class="text-center mb-4">Invoice</h2>

                <!-- Header -->
                <div class="mb-4">
                    <p class="mb-1"><strong>Order #<?= isset($order->order_id) ? htmlspecialchars($order->order_id) : ''; ?></strong></p>
                    <p class="mb-1">Order Date: <?= isset($order->order_date) ? date("d M Y", strtotime($order->order_date)) : ''; ?></p>
                    <p class="mb-0">
                        Status:
                        <?php
                        $statusClass = 'bg-warning';
                        $statusText = 'Pending';
                        if (isset($order->order_status)) {
                            switch ($order->order_status) {
                                case 1:
                                    $statusClass = 'bg-success';
                                    $statusText = 'Confirmed';
                                    break;
                                case 2:
                                    $statusClass = 'bg-dark';
                                    $statusText = 'Shipped';
                                    break;
                                case 3:
                                    $statusClass = 'bg-primary';
                                    $statusText = 'Delivered';
                                    break;
                                case 4:
                                    $statusClass = 'bg-danger';
                                    $statusText = 'Cancelled';
                                    break;
                            }
                        }
                        ?>
                        <span class="badge <?= $statusClass; ?>"><?= $statusText; ?></span>
                    </p>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Product Image</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grand_total = 0;
                            if (!empty($order->items) && is_array($order->items)) :
                                foreach ($order->items as $index => $item) :
                                    // Handle array or object
                                    $itemData = is_object($item) ? $item : (object) $item;
                                    $pro_name  = $itemData->pro_name ?? '';
                                    $pro_qty   = $itemData->pro_qty ?? 0;
                                    $pro_price = $itemData->pro_price ?? 0;
                                    $pro_image = $itemData->pro_image ?? '';
                                    $total = $pro_qty * $pro_price;
                                    $grand_total += $total;
                            ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <?php if (!empty($pro_image)) : ?>
                                                <img src="<?= base_url('uploads/products/' . $pro_image); ?>" alt="<?= htmlspecialchars($pro_name); ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                            <?php else : ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($pro_name); ?></td>
                                        <td><?= $pro_qty; ?></td>
                                        <td>₹<?= number_format($pro_price); ?></td>
                                        <td>₹<?= number_format($total); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6">No items found in this order.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <tfoot class="table-light text-end">
                            <!-- Subtotal -->
                            <tr>
                                <th colspan="5" class="text-end">Subtotal</th>
                                <th>₹<?= number_format($grand_total); ?></th>
                            </tr>

                            <!-- Discount -->
                            <?php
                            $discount = 0;
                            $discount_percent = 0;
                            $delivery = 100;

                            if ($grand_total >= 100000) {
                                $discount_percent = 15;
                                $discount = $grand_total * 0.15;
                            } elseif ($grand_total >= 70000) {
                                $discount_percent = 10;
                                $discount = $grand_total * 0.10;
                            } elseif ($grand_total >= 50000) {
                                $discount_percent = 5;
                                $discount = $grand_total * 0.05;
                            } elseif ($grand_total >= 20000) {
                                $discount_percent = 3;
                                $discount = $grand_total * 0.03;
                            }

                            if ($grand_total > 19999) $delivery = 0;
                            $final_total = ($grand_total - $discount) + $delivery;
                            ?>
                            <?php if ($discount > 0) : ?>
                                <tr>
                                    <th colspan="5" class="text-end">Discount (<?= $discount_percent; ?>%)</th>
                                    <th>- ₹<?= number_format($discount); ?></th>
                                </tr>
                            <?php endif; ?>

                            <!-- Delivery -->
                            <tr>
                                <th colspan="5" class="text-end">Delivery Charge</th>
                                <th>₹<?= number_format($delivery); ?></th>
                            </tr>

                            <!-- Final Total -->
                            <tr>
                                <th colspan="5" class="text-end">Total Price</th>
                                <th><strong>₹<?= number_format($final_total); ?></strong></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>