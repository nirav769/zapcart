<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Auth_model');
    }


    public function add_admin()
    {

        if ($this->input->server('REQUEST_METHOD') === 'POST') {


            $this->form_validation->set_rules('first_name', 'First Name', 'required|alpha');
            $this->form_validation->set_rules('last_name', 'Last Name', 'required|alpha');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[admins.email]', ['is_unique' => 'The Email is Already Exist, Add New Email']);
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run() == true) {
                $data = $this->input->post();
                $check = $this->Auth_model->admin_add($data);

                if ($check) {
                    redirect('Auth/login');
                } else {
                    redirect('Auth/add_admin');
                }
            }
        }
        $this->load->view('admin/add_admin');
    }



    public function login()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() == TRUE) {
                $email = $this->input->post('email');
                $password = $this->input->post('password');

                $admin = $this->Auth_model->login($email);

                if ($admin) {
                    if (password_verify($password, $admin->password)) {
                        // Store login session
                        $this->session->set_userdata('admin_id', $admin->id);


                        redirect('Dashboard');
                    } else {
                        $this->session->set_flashdata('error', 'Invalid Password');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Email not found');
                }

                // redirect after login attempt
                redirect('Auth/login');
            } else {
                // validation failed: reload form with errors
                $this->load->view('admin/admin_login');
            }
        } else {
            // default GET request
            $this->load->view('admin/admin_login');
        }
    }

    public function logout()
    {
        // Destroy all session data
        $this->session->sess_destroy();

        // Redirect to login page
        redirect('Auth/login');
    }
}
