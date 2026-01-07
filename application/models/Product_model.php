<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Kolkata');
    }

    // Add Product
    public function add_product($postData, $files)
    {
        $this->load->library('upload');
        $config['upload_path'] = './uploads/products/';
        $config['allowed_types'] = 'jpg|jpeg|png';

        $image = '';
        if (!empty($_FILES['pro_image']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('pro_image')) {
                $upload_data = $this->upload->data();
                $image = $upload_data['file_name'];
            }
        }

        // Gallery Upload
        $gallery_images = [];
        if (!empty($_FILES['gallery_image']['name'][0])) {
            $filecount = count($_FILES['gallery_image']['name']);
            for ($i = 0; $i < $filecount; $i++) {
                $_FILES['gallery']['name'] = $files['gallery_image']['name'][$i];
                $_FILES['gallery']['type'] = $files['gallery_image']['type'][$i];
                $_FILES['gallery']['tmp_name'] = $files['gallery_image']['tmp_name'][$i];
                $_FILES['gallery']['error'] = $files['gallery_image']['error'][$i];
                $_FILES['gallery']['size'] = $files['gallery_image']['size'][$i];

                $this->upload->initialize($config);
                if ($this->upload->do_upload('gallery')) {
                    $filedata = $this->upload->data();
                    $gallery_images[] = $filedata['file_name'];
                }
            }
        }

        $postData['pro_id'] = mt_rand(11111, 99999);
        $postData['pro_image'] = $image;
        $postData['gallery_image'] = json_encode($gallery_images);
        $postData['slug'] = $this->slug($postData['pro_name']);
        $postData['added_on'] = date('d-m-Y');

        // Stock initial value
        $postData['stock'] = isset($postData['stock']) ? $postData['stock'] : 0;
        $postData['sold'] = 0;

        return $this->db->insert('products', $postData);
    }

    public function slug($string)
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    }

    // Get all products
    public function products_show()
    {
        $this->db->select('products.*, categories.cat_name, subcategories.sub_cat_name');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category_id', 'left');
        $this->db->join('subcategories', 'subcategories.sub_cat_id = products.sub_category_id', 'left');
        return $this->db->get()->result();
    }

    // Delete Product
    public function delete_product($pro_id)
    {
        $product = $this->db->where('pro_id', $pro_id)->get('products')->row();
        if ($product) {
            if (!empty($product->pro_image) && file_exists('./uploads/products/' . $product->pro_image)) {
                unlink('./uploads/products/' . $product->pro_image);
            }
            if (!empty($product->gallery_image)) {
                $gallery_images = json_decode($product->gallery_image, true);
                if (is_array($gallery_images)) {
                    foreach ($gallery_images as $img) {
                        if (!empty($img) && file_exists('./uploads/products/' . $img)) {
                            unlink('./uploads/products/' . $img);
                        }
                    }
                }
            }
            $this->db->where('pro_id', $pro_id);
            return $this->db->delete('products');
        }
        return false;
    }

    // Get single product
    public function get_product_by_id($pro_id)
    {
        return $this->db->where('pro_id', $pro_id)->get('products')->row();
    }

    // Update Product
    public function update_product($pro_id, $postData, $files, $oldProduct)
    {
        $this->load->library('upload');
        $config['upload_path'] = './uploads/products/';
        $config['allowed_types'] = 'jpg|jpeg|png';

        // Main image update
        if (!empty($_FILES['pro_image']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('pro_image')) {
                $upload_data = $this->upload->data();
                $postData['pro_image'] = $upload_data['file_name'];
                if (!empty($oldProduct->pro_image) && file_exists('./uploads/products/' . $oldProduct->pro_image)) {
                    unlink('./uploads/products/' . $oldProduct->pro_image);
                }
            }
        } else {
            $postData['pro_image'] = $oldProduct->pro_image;
        }

        // Gallery images update
        if (!empty($_FILES['gallery_image']['name'][0])) {
            if (!empty($oldProduct->gallery_image)) {
                $old_gallery = json_decode($oldProduct->gallery_image, true);
                if (is_array($old_gallery)) {
                    foreach ($old_gallery as $img) {
                        if (!empty($img) && file_exists('./uploads/products/' . $img)) {
                            unlink('./uploads/products/' . $img);
                        }
                    }
                }
            }
            $gallery_images = [];
            $filecount = count($_FILES['gallery_image']['name']);
            for ($i = 0; $i < $filecount; $i++) {
                $_FILES['gallery']['name'] = $files['gallery_image']['name'][$i];
                $_FILES['gallery']['type'] = $files['gallery_image']['type'][$i];
                $_FILES['gallery']['tmp_name'] = $files['gallery_image']['tmp_name'][$i];
                $_FILES['gallery']['error'] = $files['gallery_image']['error'][$i];
                $_FILES['gallery']['size'] = $files['gallery_image']['size'][$i];
                $this->upload->initialize($config);
                if ($this->upload->do_upload('gallery')) {
                    $filedata = $this->upload->data();
                    $gallery_images[] = $filedata['file_name'];
                }
            }
            $postData['gallery_image'] = json_encode($gallery_images);
        } else {
            $postData['gallery_image'] = $oldProduct->gallery_image;
        }

        $postData['slug'] = $this->updateslug($postData['pro_name']);
        $postData['updated_on'] = date('d-m-Y');

        $this->db->where('pro_id', $pro_id);
        return $this->db->update('products', $postData);
    }

    public function updateslug($string)
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    }

    // 🔹 Update Stock after order
    public function update_stock($pro_id, $qty)
    {
        $qty = (int)$qty;
        $this->db->set('stock', 'stock - ' . $qty, FALSE);
        $this->db->set('sold', 'sold + ' . $qty, FALSE);
        $this->db->where('pro_id', $pro_id);
        return $this->db->update('products');
    }
}
