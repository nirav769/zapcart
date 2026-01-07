<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Product_model');
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function get_subcategories()
    {
        $this->load->model('Subcategory_model');
        $cat_id =  $this->input->post('cat_id');
        $result = $this->Subcategory_model->get_subcategories_by_category($cat_id);
        echo json_encode($result);
    }



    public function index()
    {
        $data['products'] = $this->Product_model->products_show();
        $this->load->view('admin/product_show', $data);
    }


    public function add()
    {
        $this->load->model('Category_model');
        $data['category'] = $this->Category_model->get_all_categories();

        $this->form_validation->set_rules('category_id', 'Category', 'required');
        $this->form_validation->set_rules('sub_category_id', 'Subcategory', 'required');
        $this->form_validation->set_rules('pro_name', 'Product Name', 'required|min_length[2]');
        $this->form_validation->set_rules('brand', 'Brand', 'required');
        $this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');
        $this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stock', 'required|integer');
        $this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
        $this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'required');
        $this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if (empty($_FILES['pro_image']['name'])) {
            $this->form_validation->set_rules('pro_image', 'Product Image', 'required');
        }

        if ($this->form_validation->run() == true) {
            $postData = $this->input->post();
            $result =  $this->Product_model->add_product($postData, $_FILES);

            if ($result) {
                $this->session->set_flashdata('success', 'Product Added successfully.');
                redirect('Products');
            } else {
                $this->session->set_flashdata('success', 'Product Not Added successfully.');
                redirect('Products/add');
            }
        } else {
            $this->load->view('admin/product_add', $data);
        }
    }



    public function delete($pro_id)
    {
        if (!empty($pro_id)) {
            $delete = $this->Product_model->delete_product($pro_id);

            if ($delete) {
                $this->session->set_flashdata('success', 'Product deleted successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete Product');
            }
        } else {
            $this->session->set_falshdata('error', 'Invalid Product ID.');
        }
        redirect('Products');
    }



    public function edit($pro_id)
    {
        $this->load->model('Category_model');
        $this->load->model('Subcategory_model');

        // Product fetch
        $product = $this->Product_model->get_product_by_id($pro_id);

        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('Products');
        }

        // Categories & Subcategories load
        $data['category'] = $this->Category_model->get_all_categories();
        $data['subcategories'] = $this->Subcategory_model->get_subcategories_by_category($product->category_id);


        // Current product data
        $data['product'] = $product;

        // Form Validation
        $this->form_validation->set_rules('category_id', 'Category', 'required');
        $this->form_validation->set_rules('sub_category_id', 'Subcategory', 'required');
        $this->form_validation->set_rules('pro_name', 'Product Name', 'required|min_length[2]');
        $this->form_validation->set_rules('brand', 'Brand', 'required');
        $this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');
        $this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stock', 'required|integer');
        $this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
        $this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'required');
        $this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');


        if ($this->form_validation->run() == true) {
            $postData = $this->input->post();

            $result = $this->Product_model->update_product($pro_id, $postData, $_FILES, $product);
            if ($result) {
                $this->session->set_flashdata('success', 'Product updated successfully.');
                redirect('Products');
            } else {
                $this->session->set_flashdata('error', 'Failed to update product.');
                redirect('Products/edit/' . $pro_id);
            }
        } else {
            $this->load->view('admin/product_edit', $data);
        }
    }
}
