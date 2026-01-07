<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Orders List</title>
    <style>
        #ordersTable thead th {
            text-align: center;
        }

        .card-body {
            overflow-x: auto;
        }
    </style>
</head>

<body>
    <?php
    $success = $this->session->flashdata('success');
    $error   = $this->session->flashdata('error');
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

    <div class="layout-wrapper layout-content-navbar">
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Orders List</h4>
                </div>

                <div class="card">
                    <div class="card-body card-datatable dataTable_select text-nowrap">
                        <table id="ordersTable" class="dt-select-table table table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>City</th>
                                    <th>Total</th>
                                    <th>Pay Mode</th>
                                    <th>Order Date</th>
                                    <th>Delivery Date</th>
                                    <th>Order Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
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
                                if (!empty($orders)) {
                                    foreach ($orders as $index => $order) { ?>
                                        <tr>
                                            <td><?= $index + 1; ?></td>
                                            <td><?= htmlspecialchars($order->order_id); ?></td>
                                            <td><?= htmlspecialchars($order->cust_name); ?></td>
                                            <td><?= htmlspecialchars($order->cust_email); ?></td>
                                            <td><?= htmlspecialchars($order->cust_mobile); ?></td>
                                            <td><?= htmlspecialchars($order->city); ?></td>
                                            <td>₹<?= number_format($order->total); ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= htmlspecialchars($order->pay_mode); ?>
                                                </span>
                                            </td>

                                            <td><?= htmlspecialchars($order->order_date); ?></td>
                                            <td><?= htmlspecialchars($order->delivery_date); ?></td>
                                            <td>
                                                <span id="badge-<?= $order->order_id ?>"
                                                    class="badge bg-<?= $statusColors[$order->order_status] ?>">
                                                    <?= $statusLabels[$order->order_status] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('orders/view/' . $order->order_id); ?>"
                                                    class="btn btn-info btn-sm mb-1">
                                                    <i class="ri-eye-line"></i> View
                                                </a>

                                                <!-- Status Dropdown -->
                                                <select class="form-select form-select-sm mt-1 status-dropdown"
                                                    data-id="<?= $order->order_id ?>">
                                                    <?php foreach ($statusLabels as $key => $label) { ?>
                                                        <option value="<?= $key ?>"
                                                            <?= $order->order_status == $key ? 'selected' : '' ?>>
                                                            <?= $label ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="12">No orders found.</td>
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
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#ordersTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                lengthMenu: [5, 10, 25, 50, 100],
                pageLength: 10,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // ✅ Event delegation for dynamically rendered rows
            $('#ordersTable').on("change", ".status-dropdown", function() {
                var order_id = $(this).data("id");
                var new_status = $(this).val();

                $.ajax({
                    url: "<?= base_url('orders/ajax_change_status'); ?>",
                    type: "POST",
                    data: {
                        order_id: order_id,
                        order_status: new_status
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#badge-" + order_id)
                                .text(response.label)
                                .removeClass()
                                .addClass("badge bg-" + response.color);
                        } else {
                            alert("Failed to update status!");
                        }
                    }
                });
            });
        });
    </script>

</body>

</html>