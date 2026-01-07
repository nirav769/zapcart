<?php $this->load->view('admin/header'); ?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">Edit Category</h4>

        <!-- Flash Messages -->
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
                        <!-- enctype added for file upload -->
                        <form action="<?= base_url('Categories/edit/' . $category->cat_id); ?>" method="post" enctype="multipart/form-data">

                            <!-- Category Name -->
                            <div class="mb-3">
                                <label class="form-label" for="cat_name">Category Name</label>
                                <input type="text"
                                    class="form-control <?= form_error('cat_name') ? 'is-invalid' : ''; ?>"
                                    id="cat_name"
                                    name="cat_name"
                                    placeholder="Enter category name"
                                    value="<?= set_value('cat_name', $category->cat_name); ?>" />
                                <div class="invalid-feedback"><?= form_error('cat_name'); ?></div>
                            </div>


                            <!-- Category Image -->
                            <div class="mb-3">
                                <label class="form-label">Old Category Image</label>
                                <?php if (!empty($category->cat_image)) { ?>
                                    <div class="mt-2">
                                        <img src="<?= base_url('uploads/categories/' . $category->cat_image); ?>" alt="" width="80" height="80">
                                    </div>
                                <?php } ?><br>
                                <label class="form-label">Add New Category Image</label>
                                <input type="file" name="cat_image" class="form-control <?= isset($upload_error) ? 'is-invalid' : ''; ?>">

                                <?php if (isset($upload_error)) { ?>
                                    <div class="invalid-feedback"><?= $upload_error; ?></div>
                                <?php } ?>
                            </div>


                            <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select id="status" name="status" class="form-select <?= form_error('status') ? 'is-invalid' : ''; ?>">
                                    <option value="">Select Status</option>
                                    <option value="1" <?= set_select('status', '1', $category->status == '1'); ?>>Active</option>
                                    <option value="0" <?= set_select('status', '0', $category->status == '0'); ?>>Inactive</option>
                                </select>
                                <div class="invalid-feedback"><?= form_error('status'); ?></div>
                            </div>



                            <!-- Buttons -->
                            <button type="submit" class="btn btn-primary">Update Category</button>
                            <a href="<?= base_url('Categories'); ?>" class="btn btn-outline-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?php $this->load->view('admin/footer'); ?>