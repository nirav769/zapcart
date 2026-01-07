<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Subcategory List</title>
    <style>
        #subcategoryTable thead th {
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    $success = $this->session->flashdata('success');
    $error = $this->session->flashdata('error');
    if ($success) { ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    <?php }
    if ($error) { ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php   } ?>

    <div class="layout-wrapper layout-content-navbar">
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                <!-- Page Header + Add Button -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Subcategory List</h4>
                    <a href="<?= base_url('Subcategories/add'); ?>" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> Add New Subcategory
                    </a>
                </div>
                <div class="card">
                    <h5 class="card-header text-center text-md-start pb-md-0">Subcategory List</h5>
                    <div class="card-datatable dataTable_select text-nowrap">
                        <table id="subcategoryTable" class="dt-select-table table table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Sub category ID</th>
                                    <th>Sub category Name</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                    <th>Added On</th>
                                    <th>Updated On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php foreach ($subcategories as $index => $subcats) { ?>
                                    <tr>
                                        <td><?= $index + 1; ?></td>
                                        <td><?= $subcats->sub_cat_id; ?></td>
                                        <td><?= $subcats->sub_cat_name; ?></td>
                                        <td><?= $subcats->cat_name; ?></td>
                                        <td>
                                            <?php if ($subcats->status == 1) { ?>
                                                <span class="badge rounded-pill bg-label-primary me-1">Active</span>
                                            <?php } else { ?>
                                                <span class="badge rounded-pill bg-label-danger me-1">InActive</span>
                                            <?php } ?>
                                        </td>
                                        <td><?= date('d-m-Y', strtotime($subcats->added_on)); ?></td>
                                        <td><?= !empty($subcats->updated_on) ? date('d-m-Y', strtotime($subcats->updated_on)) : ''; ?></td>
                                        <td>
                                            <a href="<?php echo base_url('Subcategories/edit/' . $subcats->sub_cat_id); ?>" class="btn btn-sm btn-info"><i class="ri-edit-box-line"></i></a>
                                            <a href="<?php echo base_url('Subcategories/delete/' . $subcats->sub_cat_id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this Subcategory?')"><i class="ri-delete-bin-6-line"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <!-- / Content -->

            <?php $this->load->view('admin/footer'); ?>

            <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- DataTables initialization -->
    <script>
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('.dt-select-table')) {
                $('.dt-select-table').DataTable({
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
            }
        });
    </script>
</body>

</html>