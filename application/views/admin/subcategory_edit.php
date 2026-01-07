<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Subcategory</title>
</head>

<body>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4">Update Subcategory</h4>

            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="<?= base_url('Subcategories/edit/' . $subcategory->sub_cat_id); ?>" method="post">

                                <!-- Category Dropdown -->
                                <div class="mb-3">
                                    <label class="form-label" for="cat_id">Select Category</label>
                                    <select class="form-select <?= form_error('cat_id') ? 'is-invalid' : ''; ?>" id="cat_id" name="cat_id">
                                        <option value="">-- Select Category --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->id; ?>" <?= ($cat->id == $subcategory->cat_id) ? 'selected' : ''; ?>>
                                                <?= $cat->cat_name; ?>
                                            </option>

                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('cat_id'); ?></div>
                                </div>

                                <!-- Subcategory Name -->
                                <div class="mb-3">
                                    <label class="form-label" for="sub_cat_name">Subcategory Name</label>
                                    <input type="text"
                                        class="form-control <?= form_error('sub_cat_name') ? 'is-invalid' : ''; ?>"
                                        id="sub_cat_name" name="sub_cat_name"
                                        value="<?= set_value('sub_cat_name', $subcategory->sub_cat_name); ?>" />
                                    <div class="invalid-feedback"><?= form_error('sub_cat_name'); ?></div>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <label class="form-label" for="status">Status</label>
                                    <select id="status" name="status" class="form-select <?= form_error('status') ? 'is-invalid' : ''; ?>">
                                        <option value="">Select Status</option>
                                        <option value="1" <?= set_select('status', '1', $subcategory->status == 1); ?>>Active</option>
                                        <option value="0" <?= set_select('status', '0', $subcategory->status == 0); ?>>Inactive</option>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('status'); ?></div>
                                </div>

                                <!-- Buttons -->
                                <button type="submit" class="btn btn-primary">Update Subcategory</button>
                                <a href="<?= base_url('Subcategories'); ?>" class="btn btn-outline-secondary">Cancel</a>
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