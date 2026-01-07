<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Users List</title>
    <style>
        #usersTable thead th {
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
                    <h4 class="fw-bold">Users List</h4>
                </div>

                <div class="card">
                    <div class="card-body card-datatable dataTable_select text-nowrap">
                        <table id="usersTable" class="dt-select-table table table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>#</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>State</th>
                                    <th>City</th>
                                    <th>Address</th>
                                    <th>Pincode</th>
                                    <!-- <th>Status</th> -->
                                    <!-- <th>IP</th> -->
                                    <th>Image</th>
                                    <th>Added On</th>
                                    <th>Profile Updated On</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php if (!empty($users)) {
                                    foreach ($users as $index => $user) { ?>
                                        <tr>
                                            <td><?= $index + 1; ?></td>
                                            <td><?= htmlspecialchars($user->user_id); ?></td>
                                            <td><?= htmlspecialchars(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')); ?></td>
                                            <td><?= htmlspecialchars($user->email ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->phone ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->state ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->city ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->address ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->pincode ?? ''); ?></td>
                                            <!-- <td>
                                                <?php if ($user->status == '1') { ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-danger">Inactive</span>
                                                <?php } ?>
                                            </td> -->
                                            <!-- <td><?= htmlspecialchars($user->ip); ?></td> -->
                                            <td>
                                                <?php if (!empty($user->user_image)) { ?>
                                                    <img src="<?= base_url('uploads/users/' . $user->user_image); ?>" alt="User Image" width="50" height="50" style="border-radius:50%;">
                                                <?php } ?>
                                            </td>
                                            <td><?= htmlspecialchars($user->added_on ?? ''); ?></td>
                                            <td><?= htmlspecialchars($user->updated_on ?? ''); ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="14">No users found.</td>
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
            $('#usersTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                lengthMenu: [5, 10, 25, 50, 100],
                pageLength: 5,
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
        });
    </script>
</body>

</html>