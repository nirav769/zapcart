<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Admin_model');
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }



    public function profile()
    {
        $this->load->view('admin/profile');
    }



    public function profile_complete()
    {
        $this->load->library('upload');


        $admin_id = $this->session->userdata('admin_id'); // Logged-in user ID
        $data['admin'] = $this->Admin_model->get_admin_by_id($admin_id); // Load current user data

        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // ---------- FORM VALIDATION ----------
            $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
            $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');

            // Initialize custom error variable
            $file_upload_error = '';

            // Custom image validation only if file is uploaded
            if (!empty($_FILES['upload']['name'])) {
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                $file_type = $_FILES['upload']['type'];
                $file_size = $_FILES['upload']['size'];

                if (!in_array($file_type, $allowed_types)) {
                    $this->form_validation->set_message('upload', 'Only JPG, PNG, and GIF images are allowed.');
                    $this->session->set_flashdata('error', 'Only JPG, PNG, and GIF images are allowed.');
                    redirect('admin/profile_complete');
                }

                if ($file_size > 800 * 1024) { // 800 KB limit
                    $this->form_validation->set_message('upload', 'The image size should not exceed 800 KB.');
                    $this->session->set_flashdata('error', 'The image size should not exceed 800 KB.');
                    redirect('admin/profile_complete');
                }
            }

            if ($this->form_validation->run() == true && $file_upload_error == '') {

                $profile_image = $data['admin']->image;

                // ---------- FILE UPLOAD ----------
                if (($_FILES['upload']['name'])) {
                    $config['upload_path']   = './uploads/admins/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size']      = 800;
                    $config['file_name']     = time() . '_' . $_FILES['upload']['name'];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('upload')) {
                        $upload_data = $this->upload->data();
                        $profile_image = $upload_data['file_name'];

                        // Delete old image
                        if (!empty($data['admin']->image) && file_exists('./uploads/admins/' . $data['admin']->image)) {
                            unlink('./uploads/admins/' . $data['admin']->image);
                        }
                    } else {
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                        redirect('admin/profile_complete');
                    }
                }
                $status = 1;
                // ---------- DATA ARRAY ----------
                $update_data = array(
                    'first_name'    => $this->input->post('first_name'),
                    'last_name'     => $this->input->post('last_name'),
                    'email'         => $this->input->post('email'),
                    'mobile_number' => $this->input->post('mobile_number'),
                    'state'         => $this->input->post('state'),
                    'city'          => $this->input->post('city'),
                    'status' => $status,
                    'image' => $profile_image,
                    'updated_on'    => date('d-m-Y')
                );

                $this->Admin_model->update_admin($admin_id, $update_data);

                $this->session->set_flashdata('success', 'Profile updated successfully.');
                redirect('Admin/profile');
            } else {
                $data['file_upload_error'] = $file_upload_error;
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        // ---------- LOAD VIEW ----------
        $this->load->view('Admin/profile_complete', $data);
    }

    public function delete_account()
    {
        // Check if admin is logged in
        $admin_id = $this->session->userdata('admin_id');

        if (!$admin_id) {
            redirect('Auth/login'); // Or wherever your login route is
        }

        // Check if checkbox is ticked
        if ($this->input->post('accountConfirm')) {

            // Optional: Delete profile image if exists
            $admin = $this->db->get_where('admins', ['id' => $admin_id])->row();
            if ($admin && !empty($admin->image)) {
                $image_path = FCPATH . 'uploads/admins/' . $admin->image;
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // Delete admin from DB
            $this->db->where('id', $admin_id);
            $this->db->delete('admins');

            // Destroy session
            $this->session->unset_userdata('admin_id');
            $this->session->sess_destroy();

            // Set flash message and redirect
            $this->session->set_flashdata('success', 'Account deleted successfully.');
            redirect('Auth/login');
        } else {
            $this->session->set_flashdata('error', 'Please confirm account deactivation.');
            redirect('Admin/profile');
        }
    }

    public function change_password()
    {
        $this->load->view('admin/update_password');
    }

    public function update_password()
    {
        $this->form_validation->set_rules('currentPassword', 'Current Password', 'required|trim');
        $this->form_validation->set_rules('newPassword', 'New Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirmPassword', 'Confirm Password', 'required|matches[newPassword]');

        if ($this->form_validation->run() == FALSE) {
            // View માં form_error() use થશે
            $this->load->view('admin/update_password');
            return;
        }

        $admin_id = $this->session->userdata('admin_id');
        $admin    = $this->Admin_model->get_admin_by_id($admin_id);

        $currentPassword = $this->input->post('currentPassword');
        $newPassword     = $this->input->post('newPassword');

        if (!password_verify($currentPassword, $admin->password)) {
            $this->session->set_flashdata('error', 'Current password is incorrect.');
            redirect('admin/update_password');
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->Admin_model->update_password_by_id($admin_id, $hashedPassword);

        $this->session->set_flashdata('success', 'Password updated successfully.');
        redirect(base_url('Admin/profile'));
    }
}
