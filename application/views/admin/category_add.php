<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
</head>

<body>
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">Add Category</h4>

            <!-- ✅ Flash Messages -->
            <?php if ($this->session->flashdata('success')) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('error')) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4">
                        <div class="card-body">
                            <!-- enctype multipart for file upload -->
                            <form action="<?php echo base_url('Categories/add'); ?>" method="post" enctype="multipart/form-data">

                                <!-- Category Name -->
                                <div class="mb-3">
                                    <label class="form-label" for="cat_name">Category Name</label>
                                    <input type="text" class="form-control <?= form_error('cat_name') ? 'is-invalid' : ''; ?>"
                                        id="cat_name" name="cat_name"
                                        placeholder="Enter category name"
                                        value="<?= set_value('cat_name'); ?>" />
                                    <div class="invalid-feedback"><?= form_error('cat_name'); ?></div>
                                </div>


                                <!-- Category Image -->
                                <div class="mb-3">
                                    <label class="form-label" for="cat_image">Category Image</label>
                                    <input type="file" class="form-control <?= (form_error('cat_image') || isset($upload_error)) ? 'is-invalid' : ''; ?>" id="cat_image" name="cat_image" />
                                    <?php if (form_error('cat_image')) { ?>
                                        <div class="invalid-feedback"><?= form_error('cat_image'); ?></div>
                                    <?php } elseif (!empty($upload_error)) { ?>
                                        <div class="invalid-feedback"><?= $upload_error; ?></div>
                                    <?php } ?>
                                </div>




                                <!-- Status -->
                                <div class="mb-3">
                                    <label class="form-label" for="status">Status</label>
                                    <select id="status" name="status" class="form-select <?php echo form_error('status') ? 'is-invalid' : ''; ?>">
                                        <option value="">Select Status</option>
                                        <option value="1" <?= set_select('status', '1'); ?>>Active</option>
                                        <option value="0" <?= set_select('status', '0'); ?>>Inactive</option>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('status'); ?></div>
                                </div>


                                <!-- Buttons -->
                                <button type="submit" class="btn btn-primary">Add Category</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
<?php $this->load->view('admin/footer'); ?>