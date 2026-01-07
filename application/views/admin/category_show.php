<?php $this->load->view('admin/header'); ?>
<html>

<head>
    <title>Category List</title>
    <style>
        #categoryTable thead th {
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

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Category List</h4>
                    <a href="<?= base_url('Categories/add'); ?>" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> Add New Category
                    </a>
                </div>

                <!-- Category Table -->
                <div class="card">
                    <h5 class="card-header text-center text-md-start pb-md-0">Categories</h5>
                    <div class="card-datatable dataTable_select text-nowrap">
                        <table id="categoryTable" class="dt-select-table table table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Category ID</th>
                                    <th>Category Name</th>
                                    <th>Category Image</th>
                                    <th>Status</th>
                                    <th>Added On</th>
                                    <th>Updated On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody class="text-center">
                                <?php foreach ($category as $index => $cat) { ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo $cat->cat_id; ?></td>
                                        <td><?= $cat->cat_name; ?></td>
                                        <td><img src="<?= base_url('uploads/categories/' . $cat->cat_image); ?>" alt="No Image" width="70px" height="70px"></td>
                                        <td><?php if ($cat->status == 1) { ?>
                                                <span class="badge rounded-pill bg-label-primary me-1">Active</span>
                                            <?php }
                                            if ($cat->status == 0) { ?>
                                                <span class="badge rounded-pill bg-label-danger me-1">InActive</span>
                                            <?php } ?>
                                        </td>
                                        <td><?= date('d-m-Y', strtotime($cat->added_on)); ?></td>
                                        <td>
                                            <?= !empty($cat->updated_on) ? date('d-m-Y', strtotime($cat->updated_on)) : ''; ?>
                                        </td>

                                        <td>
                                            <a href="<?php echo base_url('Categories/edit/' . $cat->cat_id); ?>" class="btn btn-sm btn-info"><i class="ri-edit-box-line"></i></a>
                                            <a href="<?php echo base_url('Categories/delete/' . $cat->cat_id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')"><i class="ri-delete-bin-6-line"></i></a>
                                        </td>
                                    </tr>
                                <?php  } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <?php $this->load->view('admin/footer'); ?>
        </div>
    </div>

    <!-- DataTables Vendor JS -->
    <script src="<?php echo base_url(); ?>assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>

    <!-- Page JS (theme init) -->
    <script src="<?php echo base_url(); ?>assets/js/tables-datatables-extensions.js"></script>

</body>

</html>