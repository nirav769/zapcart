<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Categories extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Category_model');
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function index()
    {
        $data['category'] = $this->Category_model->get_all_categories();
        $this->load->view('admin/category_show', $data);
    }


    public function add()
    {
        $this->form_validation->set_rules('cat_name', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');

        // ✅ Image required validation
        if (empty($_FILES['cat_image']['name'])) {
            $this->form_validation->set_rules('cat_image', 'Category Image', 'required');
        }

        if ($this->form_validation->run() == TRUE) {
            $data = $this->input->post();

            // ✅ Image Upload Config
            if (!empty($_FILES['cat_image']['name'])) {
                $config['upload_path']   = './uploads/categories/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 5120; // 5MB
                $config['file_name']     = time() . '_' . $_FILES['cat_image']['name'];

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('cat_image')) {
                    $uploadData = $this->upload->data();
                    $data['cat_image'] = $uploadData['file_name'];
                } else {
                    // Upload error (invalid type, size exceed, etc.)
                    $data['upload_error'] = $this->upload->display_errors('', '');
                    $this->load->view('admin/category_add', $data);
                    return;
                }
            }

            $check = $this->Category_model->add_cat($data);

            if ($check) {
                $this->session->set_flashdata('success', 'Category Added Successfully');
                redirect('Categories');
            } else {
                $this->session->set_flashdata('error', 'Category Not Added');
                redirect('Categories/add');
            }
        } else {
            $this->load->view('admin/category_add');
        }
    }


    function delete($cat_id)
    {
        if (!empty($cat_id)) {
            //  get category details to know image name
            $category = $this->Category_model->get_cat_by_cat_id($cat_id);

            if ($category) {
                //  Delete image from folder if exists
                if (!empty($category->cat_image)) {
                    $image_path = FCPATH . 'uploads/categories/' . $category->cat_image;
                    if (file_exists($image_path)) {
                        unlink($image_path); // Delete image file
                    }
                }

                //  Delete category from DB
                $delete = $this->Category_model->delete_category($cat_id);

                if ($delete) {
                    $this->session->set_flashdata('success', 'Category deleted successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to delete category.');
                }
            } else {
                $this->session->set_flashdata('error', 'Category not found.');
            }
        } else {
            $this->session->set_flashdata('error', 'Invalid Category ID.');
        }
        redirect('Categories');
    }



    public function edit($cat_id)
    {
        // Category fetch by cat_id
        $category = $this->Category_model->get_cat_by_cat_id($cat_id);

        if (!$category) {
            redirect('Categories');
        }

        // Validation rules
        $this->form_validation->set_rules('cat_name', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');

        // Image validation rule
        if (empty($_FILES['cat_image']['name']) && empty($category->cat_image)) {
            // If no old image and no new upload
            $this->form_validation->set_rules('cat_image', 'Category Image', 'required');
        }

        if ($this->form_validation->run() == TRUE) {
            $data = $this->input->post();

            // Image upload if selected
            if (!empty($_FILES['cat_image']['name'])) {
                $config['upload_path'] = './uploads/categories/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = time() . '_' . $_FILES['cat_image']['name'];

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('cat_image')) {

                    // ✅ Delete old image from folder if exists
                    if (!empty($category->cat_image)) {
                        $old_image_path = FCPATH . 'uploads/categories/' . $category->cat_image;
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }

                    $uploadData = $this->upload->data();
                    $data['cat_image'] = $uploadData['file_name'];
                } else {
                    // Upload failed → set validation error
                    $this->form_validation->set_rules('cat_image', 'Category Image', 'required');
                    $this->form_validation->set_message('required', $this->upload->display_errors());
                    $data['category'] = $category;
                    return $this->load->view('admin/category_edit', $data);
                }
            } else {
                $data['cat_image'] = $category->cat_image; // Keep old image
            }

            $this->Category_model->edit_category_by_cat_id($cat_id, $data);
            redirect('Categories');
        } else {
            $data['category'] = $category;
            $this->load->view('admin/category_edit', $data);
        }
    }
}
