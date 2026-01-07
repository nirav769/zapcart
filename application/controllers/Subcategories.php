<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subcategories extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Subcategory_model');
        $this->load->model('Category_model');
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function index()
    {
        $data['subcategories'] = $this->Subcategory_model->subcat_show();
        $this->load->view('admin/subcategory_show', $data);
    }



    public function add()
    {
        $data['categories'] = $this->Category_model->all_categories();

        $this->form_validation->set_rules('cat_id', 'Category', 'required|trim');
        $this->form_validation->set_rules('sub_cat_name', 'Subcategory Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == TRUE) {
            $formData = $this->input->post();
            $insert = $this->Subcategory_model->subcat_add($formData);

            if ($insert) {
                $this->session->set_flashdata('success', 'Subcategory added successfully!');
                redirect('Subcategories');
            } else {
                $this->session->set_flashdata('error', 'Something went wrong!');
                redirect('Subcategories/add');
            }
        } else {
            $this->load->view('admin/subcategory_add', $data);
        }
    }



    function delete($subcat_id)
    {
        if (!empty($subcat_id)) {
            $delete = $this->Subcategory_model->subcat_delete($subcat_id);
            if ($delete) {
                $this->session->set_flashdata('success', 'Subcategory deleted successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete Subcategory');
            }
        } else {
            $this->session->set_flashdata('error', 'Invalid Subcategory ID.');
        }
        redirect('Subcategories');
    }




    public function edit($subcat_id)
    {
        // Subcategory fetch
        $subcategory = $this->Subcategory_model->get_subcategory_by_id($subcat_id);

        if (!$subcategory) {
            $this->session->set_flashdata('error', 'Subcategory not found');
            redirect('Subcategories');
        }

        // Categories list
        $data['categories'] = $this->Category_model->all_categories();

        // Current subcategory data
        $data['subcategory'] = $subcategory;

        // Form validation
        $this->form_validation->set_rules('cat_id', 'Category', 'required|trim');
        $this->form_validation->set_rules('sub_cat_name', 'Subcategory Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == TRUE) {
            $formData = $this->input->post();

            $update = $this->Subcategory_model->update_subcategory($subcat_id, $formData);

            if ($update) {
                $this->session->set_flashdata('success', 'Subcategory updated successfully!');
                redirect('Subcategories');
            } else {
                $this->session->set_flashdata('error', 'Subcategory update failed!');
                redirect('Subcategories/edit/' . $subcat_id);
            }
        } else {
            $this->load->view('admin/subcategory_edit', $data);
        }
    }
}
