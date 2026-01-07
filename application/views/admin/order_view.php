<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Order Details</title>
    <style>
        .order-summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .order-summary h5 {
            margin-bottom: 15px;
            font-weight: bold;
        }

        .order-summary p {
            margin: 5px 0;
        }

        #itemsTable thead th {
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    $statusLabels = [
        0 => 'Pending',
        1 => 'Confirmed',
        2 => 'Shipped',
        3 => 'Delivered',
        4 => 'Cancelled'
    ];
    $statusColors = [
        0 => 'warning',
        1 => 'info',
        2 => 'primary',
        3 => 'success',
        4 => 'danger'
    ];
    ?>

    <div class="layout-wrapper layout-content-navbar">
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Order #<?= htmlspecialchars($order['order_id']); ?> Details</h4>
                    <a href="<?= base_url('orders'); ?>" class="btn btn-secondary btn-sm">← Back to Orders</a>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h5>Customer Info</h5>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['cust_name']); ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['cust_email']); ?></p>
                    <p><strong>Mobile:</strong> <?= htmlspecialchars($order['cust_mobile']); ?></p>

                    <h5 class="mt-3">Shipping Address</h5>
                    <p><?= htmlspecialchars($order['address']); ?>, <?= htmlspecialchars($order['city']); ?>, <?= htmlspecialchars($order['state']); ?> - <?= htmlspecialchars($order['pincode']); ?></p>

                    <h5 class="mt-3">Payment & Status</h5>
                    <p><strong>Payment Mode:</strong> <?= htmlspecialchars($order['pay_mode']); ?></p>
                    <p><strong>Total:</strong> ₹<?= number_format($order['total']); ?></p>

                    <p><strong>Status:</strong>
                        <span class="badge bg-<?= $statusColors[$order['order_status']] ?>">
                            <?= $statusLabels[$order['order_status']] ?>
                        </span>
                    </p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date']); ?></p>
                </div>

                <!-- Items Table -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Order Items</h5>
                        <table id="itemsTable" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($items)) {
                                    foreach ($items as $index => $item) { ?>
                                        <tr>
                                            <td><?= $index + 1; ?></td>
                                            <td><?= htmlspecialchars($item['pro_name']); ?></td>
                                            <td><?= (int)$item['pro_qty']; ?></td>
                                            <td>₹<?= number_format($item['pro_price']); ?></td>

                                            <td>₹<?= number_format($item['pro_qty'] * $item['pro_price']); ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="5">No items found for this order.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <?php $this->load->view('admin/footer'); ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>