<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Product List</title>
    <style>
        #productTable thead th {
            text-align: center;
        }

        .card-body {
            overflow-x: auto;
            /* horizontal scroll if needed */
        }
    </style>
</head>

<body>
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

    <div class="layout-wrapper layout-content-navbar">
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Product List</h4>
                    <a href="<?= base_url('products/add'); ?>" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> Add New Product
                    </a>
                </div>

                <div class="card">
                    <div class="card-body card-datatable dataTable_select text-nowrap">
                        <table id="productTable" class="dt-select-table table table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>id</th>
                                    <th>pro id</th>
                                    <th>category name</th>
                                    <th>subcategory name</th>
                                    <th>name</th>
                                    <th>brand</th>
                                    <th>type</th>
                                    <th>highlights</th>
                                    <th>description</th>
                                    <th>meta title</th>
                                    <th>meta keywords</th>
                                    <th>meta desc</th>
                                    <th>image</th>
                                    <th>gallery images</th>
                                    <th>stocks</th>
                                    <th>sold</th>
                                    <th>price</th>
                                    <th>selling price</th>
                                    <th>status</th>
                                    <th>slug</th>
                                    <th>added on</th>
                                    <th>updated on</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php if (!empty($products)) {
                                    foreach ($products as $index => $product) { ?>
                                        <tr>
                                            <td><?= $index + 1; ?></td>
                                            <td><?= htmlspecialchars($product->pro_id); ?></td>
                                            <td><?= htmlspecialchars($product->cat_name); ?></td>
                                            <td><?= htmlspecialchars($product->sub_cat_name); ?></td>
                                            <td><?= htmlspecialchars($product->pro_name); ?></td>
                                            <td><?= htmlspecialchars($product->brand); ?></td>
                                            <td><?= htmlspecialchars($product->type); ?></td>
                                            <td><?= htmlspecialchars($product->highlights); ?></td>
                                            <td><?= htmlspecialchars($product->description); ?></td>
                                            <td><?= htmlspecialchars($product->meta_title); ?></td>
                                            <td><?= htmlspecialchars($product->meta_keywords); ?></td>
                                            <td><?= htmlspecialchars($product->meta_desc); ?></td>
                                            <td>
                                                <img src="<?= base_url('uploads/products/' . $product->pro_image); ?>" alt="<?= htmlspecialchars($product->pro_name); ?>" width="70" height="70" />
                                            </td>
                                            <td>
                                                <?php
                                                $gallery = json_decode($product->gallery_image);
                                                if (!empty($gallery) && is_array($gallery)) {
                                                    foreach ($gallery as $img) {
                                                        echo '<img src="' . base_url('uploads/products/' . $img) . '" alt="" width="50" height="50" style="margin:2px;" />';
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td><?= (int)$product->stock; ?></td>
                                            <td><?= (int)$product->sold; ?></td>
                                            <td><?= (float)$product->mrp; ?></td>
                                            <td><?= (float)$product->selling_price; ?></td>
                                            <td>
                                                <?php if ($product->status == 1) { ?>
                                                    <span class="badge rounded-pill bg-label-primary me-1">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge rounded-pill bg-label-danger me-1">InActive</span>
                                                <?php } ?>
                                            </td>
                                            <td><?= $product->slug ?></td>
                                            <td><?= htmlspecialchars($product->added_on); ?></td>
                                            <td><?= $product->updated_on; ?></td>
                                            <td><a href="<?= base_url('Products/edit/' . $product->pro_id); ?>" class="btn btn-info"><i class="ri-edit-box-line"></i></a>
                                                <a href="<?= base_url('Products/delete/' . $product->pro_id); ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this Product?')"><i class="ri-delete-bin-6-line"></i></a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="20">No products found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <?php $this->load->view('admin/footer'); ?>

            <div class="content-backdrop fade"></div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#productTable')) {
                $('#productTable').DataTable({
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