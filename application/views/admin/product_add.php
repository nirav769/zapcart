<?php $this->load->view('admin/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Add</title>
</head>

<body>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4">Add Product</h4>

            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="<?= base_url('Products/add'); ?>" method="post" enctype="multipart/form-data">
                                <!-- Category -->
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select name="category_id" id="category" class="form-select <?= form_error('category_id') ? 'is-invalid' : ''; ?>">
                                        <option value="">-- Select Category --</option>
                                        <?php foreach ($category as $cat) { ?>
                                            <option value="<?= $cat->id ?>" <?= set_select('category_id', $cat->id); ?>>
                                                <?= $cat->cat_name ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('category_id'); ?></div>
                                </div>

                                <!-- Subcategory -->
                                <div class="mb-3">
                                    <label for="sub_category" class="form-label">Subcategory</label>
                                    <select name="sub_category_id" id="sub_category" class="form-select <?= form_error('sub_category_id') ? 'is-invalid' : ''; ?>">
                                        <option value="">-- Select Sub Category --</option>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('sub_category_id'); ?></div>
                                </div>

                                <!-- Product Type Dropdown -->
                                <div class="mb-3">
                                    <label for="type" class="form-label">Product Type</label>
                                    <select name="type" id="type" class="form-select <?= form_error('type') ? 'is-invalid' : ''; ?>">
                                        <option value="">-- Select Product Type --</option>
                                        <option value="New" <?= set_select('type', 'New'); ?>>New</option>
                                        <option value="Featured" <?= set_select('type', 'Featured'); ?>>Featured</option>
                                        <option value="Top seller" <?= set_select('type', 'Top seller'); ?>>Top Seller</option>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('type'); ?></div>
                                </div>



                                <!-- Product Name -->
                                <div class="mb-3">
                                    <label for="pro_name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control <?= form_error('pro_name') ? 'is-invalid' : ''; ?>" name="pro_name" id="pro_name" value="<?= set_value('pro_name'); ?>">
                                    <div class="invalid-feedback"><?= form_error('pro_name'); ?></div>
                                </div>

                                <!-- Brand -->
                                <div class="mb-3">
                                    <label for="brand" class="form-label">Brand</label>
                                    <input type="text" class="form-control <?= form_error('brand') ? 'is-invalid' : ''; ?>" name="brand" id="brand" value="<?= set_value('brand'); ?>">
                                    <div class="invalid-feedback"><?= form_error('brand'); ?></div>
                                </div>



                                <!-- Highlights -->
                                <div class="mb-3">
                                    <label for="highlights" class="form-label">Highlights</label>
                                    <textarea class="form-control" name="highlights" id="highlights" rows="3"></textarea>
                                </div>

                                <!-- Description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control <?= form_error('description') ? 'is-invalid' : ''; ?>" name="description" id="description" rows="4"></textarea>
                                    <div class="invalid-feedback"><?= form_error('description'); ?></div>
                                </div>

                                <!-- Meta Title -->
                                <div class="mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control <?= form_error('meta_title') ? 'is-invalid' : ''; ?>" name="meta_title" id="meta_title" value="<?= set_value('meta_title'); ?>">
                                    <div class="invalid-feedback"><?= form_error('meta_title'); ?></div>
                                </div>

                                <!-- Meta Keywords -->
                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control <?= form_error('meta_keywords') ? 'is-invalid' : ''; ?>" name="meta_keywords" id="meta_keywords" value="<?= set_value('meta_keywords'); ?>">
                                    <div class="invalid-feedback"><?= form_error('meta_keywords'); ?></div>
                                </div>

                                <!-- Meta Description -->
                                <div class="mb-3">
                                    <label for="meta_desc" class="form-label">Meta Description</label>
                                    <textarea class="form-control <?= form_error('meta_desc') ? 'is-invalid' : ''; ?>" name="meta_desc" id="meta_desc" rows="3"><?= set_value('meta_desc'); ?></textarea>
                                    <div class="invalid-feedback"><?= form_error('meta_desc'); ?></div>
                                </div>

                                <!-- Main Image -->
                                <div class="mb-3">
                                    <label for="pro_main_image" class="form-label">Image</label>
                                    <input type="file" class="form-control <?= isset($upload_error) || form_error('pro_image') ? 'is-invalid' : ''; ?>" name="pro_image" id="pro_main_image" accept="image/*">
                                    <?php if (isset($upload_error)) { ?>
                                        <div class="invalid-feedback"><?= $upload_error ?></div>
                                    <?php } elseif (form_error('pro_image')) { ?>
                                        <div class="invalid-feedback"><?= form_error('pro_image') ?></div>
                                    <?php } ?>
                                </div>

                                <!-- Gallery Images -->
                                <div class="mb-3">
                                    <label for="gallery_image" class="form-label">Gallery Images</label>
                                    <input type="file" class="form-control" name="gallery_image[]" id="gallery_image" accept="image/*" multiple>
                                </div>

                                <!-- Stock -->
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock Quantity</label>
                                    <input type="number" class="form-control <?= form_error('stock') ? 'is-invalid' : ''; ?>" name="stock" id="stock" min="0" value="<?= set_value('stock'); ?>">
                                    <div class="invalid-feedback"><?= form_error('stock'); ?></div>
                                </div>

                                <!-- MRP -->
                                <div class="mb-3">
                                    <label for="mrp" class="form-label">MRP (₹)</label>
                                    <input type="number" step="0.01" class="form-control <?= form_error('mrp') ? 'is-invalid' : ''; ?>" name="mrp" id="mrp" min="0" value="<?= set_value('mrp'); ?>">
                                    <div class="invalid-feedback"><?= form_error('mrp'); ?></div>
                                </div>

                                <!-- Selling Price -->
                                <div class="mb-3">
                                    <label for="selling_price" class="form-label">Selling Price (₹)</label>
                                    <input type="number" step="0.01" class="form-control <?= form_error('selling_price') ? 'is-invalid' : ''; ?>" name="selling_price" id="selling_price" min="0" value="<?= set_value('selling_price'); ?>">
                                    <div class="invalid-feedback"><?= form_error('selling_price'); ?></div>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select <?= form_error('status') ? 'is-invalid' : ''; ?>">
                                        <option value="">-- Select Status --</option>
                                        <option value="1" <?= set_select('status', '1'); ?>>Active</option>
                                        <option value="0" <?= set_select('status', '0'); ?>>Inactive</option>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('status'); ?></div>
                                </div>

                                <!-- Submit + Reset -->
                                <button type="submit" class="btn btn-primary">Add Product</button>
                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</body>

</html>
<?php $this->load->view('admin/footer'); ?>

<script>
    $(document).ready(function() {
        $('#category').on('change', function() {
            var cate_id = $(this).val();
            if (cate_id != '') {
                $.ajax({
                    url: "<?php echo base_url('Products/get_subcategories'); ?>",
                    method: "post",
                    data: {
                        cat_id: cate_id
                    },
                    dataType: "json",
                    success: function(data) {
                        $('#sub_category').html('<option value="">-- Select Sub Category --</option>');
                        $.each(data, function(key, value) {
                            $('#sub_category').append('<option value="' + value.sub_cat_id + '">' + value.sub_cat_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_category').html('<option value="">-- Select Category --</option>');
            }
        });
    });
</script>