<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        .card-metric {
            min-height: 160px;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s;
            background: #fff;
            position: relative;
        }

        .card-metric:hover {
            transform: translateY(-4px);
        }

        .card-metric h3 {
            font-weight: 700;
            font-size: 26px;
            margin: 0;
            color: #222;
        }

        .card-metric p {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #666;
        }

        /* icon position top-right */
        .avatar-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 15px;
            right: 15px;
        }

        /* Different colors for each card icon */
        .avatar-orders {
            background: rgba(99, 102, 241, 0.12);
            color: #6366f1;
        }

        .avatar-sales {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;

        }

        .avatar-customers {
            background: rgba(238, 202, 25, 0.15);
            color: #eab308;
        }

        .avatar-stock {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }

        .avatar-box i {
            font-size: 20px;
        }

        /* badges same small size */
        .badge-pill {
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            /* 👈 size fix */
            margin: 3px;
            display: inline-block;
        }

        .badge-pending {
            background: #facc15;
            color: #222;
        }

        .badge-confirmed {
            background: #38bdf8;
            color: #fff;
        }

        .badge-shipped {
            background: #6366f1;
            color: #fff;
        }

        .badge-delivered {
            background: #22c55e;
            color: #fff;
        }

        .badge-cancelled {
            background: #ef4444;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <!-- Row 1: Key Metrics -->
            <div class="row g-4 mb-4">

                <!-- Total Orders -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card-metric">
                        <p>Total Orders</p>
                        <h3 class="text-primary"><?= number_format($totalOrders); ?> <span class="text-dark">Orders</span></h3>
                        <div class="avatar-box avatar-orders">
                            <i class="ri-shopping-cart-line"></i>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <span class="badge-pill badge-pending">Pending: <?= $pendingOrders; ?></span>
                                <span class="badge-pill badge-confirmed">Confirmed: <?= $confirmedOrders; ?></span>
                            </div>
                            <div class="col-6">
                                <span class="badge-pill badge-shipped">Shipped: <?= $shippedOrders; ?></span>
                                <span class="badge-pill badge-delivered">Delivered: <?= $deliveredOrders; ?></span>
                                <span class="badge-pill badge-cancelled">Cancelled: <?= $cancelledOrders; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Sales -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card-metric">
                        <p>Total Sales</p>
                        <h3 class="text-success mb-2">₹ <?= number_format($totalSales); ?></h3>
                        <small class="text-success"><span class="text-dark">Today's Sales:</span> ₹ <?= number_format($todaysSales); ?></small>
                        <div class="col">
                            <small class="text-success"><span class="text-dark">Monthly Sales:</span> ₹ <?= number_format($monthlySales); ?></small>
                        </div>
                        <div class="avatar-box avatar-sales">
                            <i class="ri-bar-chart-2-line"></i>
                        </div>
                    </div>
                </div>


                <!-- Total Customers -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card-metric">
                        <p>Total Customers</p>
                        <h3 class="text-warning"><?= number_format($totalCustomers); ?><span class="text-dark"> Customers</span></h3>
                        <div class="avatar-box avatar-customers">
                            <i class="ri-user-line"></i>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Products -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card-metric">
                        <p>Low Stock Products</p>
                        <h3 class="text-danger"><?= $lowStockProducts; ?><span class="text-dark"> Products</span></h3>
                        <div class="avatar-box avatar-stock">
                            <i class="ri-alert-line"></i>
                        </div>
                        <!-- <div class="mt-2">
                            <span class="badge-pill badge-cancelled">Restock Soon</span>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Row 2: Latest Orders Table -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Latest Orders</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Order Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $statusColors = ['0' => 'warning', '1' => 'info', '2' => 'primary', '3' => 'success', '4' => 'danger'];
                                    $statusLabels = ['0' => 'Pending', '1' => 'Confirmed', '2' => 'Shipped', '3' => 'Delivered', '4' => 'Cancelled'];
                                    $latestOrders5 = array_slice($latestOrders, 0, 5);
                                    foreach ($latestOrders5 as $i => $order) { ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= $order['order_id'] ?></td>
                                            <td><?= $order['cust_name'] ?></td>
                                            <td>₹<?= number_format($order['total']) ?></td>
                                            <td><span class="badge bg-<?= $statusColors[$order['order_status']] ?>"><?= $statusLabels[$order['order_status']] ?></span></td>
                                            <td><?= $order['order_date'] ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Recent Users -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Recent Users</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover text-center">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($recentUsers, 0, 5) as $user) { ?>
                                        <tr>
                                            <td><?= $user['first_name'] . ' ' . $user['last_name'] ?></td>
                                            <td><?= $user['email'] ?></td>
                                            <td><?= $user['added_on'] ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php $this->load->view('admin/footer'); ?>
</body>

</html>