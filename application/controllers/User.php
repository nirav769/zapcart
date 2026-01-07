<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
        $this->load->model(['User_model', 'Cart_model', 'Home_model', 'Wishlist_model']);
    }


    public function index() {}

    public function login()
    {
        if (!empty($this->session->userdata('login_id'))) {
            redirect('Cart');
        }
        $this->form_validation->set_rules('email',    'Email',    'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');

        if ($this->form_validation->run()) {
            $post = $this->input->post();
            $check = $this->User_model->login($post);
            if ($check) {
                $this->session->set_flashdata('success', 'Login successFully!');
                redirect('Cart');
            } else {
                $this->session->set_flashdata('error', 'Email Or Password Incorrect');
                redirect('User/login');
            }
        } else {
            $this->load->view('front/login');
        }
    }



    public function register()
    {
        if (!empty($this->session->userdata('login_id'))) {
            redirect('Cart');
        }
        $this->form_validation->set_rules('first_name',     'FirstName', 'required|trim');
        $this->form_validation->set_rules('last_name',     'LastName', 'required|trim');
        $this->form_validation->set_rules('email',    'Email',    'required|trim|valid_email|is_unique[users.email]', ['is_unique' => 'This Email is Already Exist Enter Diffrent Email']);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');

        if ($this->form_validation->run()) {
            $post = $this->input->post();
            $check =  $this->User_model->register($post);

            if ($check) {
                $this->session->set_flashdata('success', 'Account Create Successfully!');
                redirect('User/login');
            } else {
                $this->session->set_flashdata('error', 'Something went wrong, please try again.');
                redirect('User/register');
            }
        } else {
            $this->load->view('front/register');
        }
    }



    public function profile()
    {
        if (!$this->session->userdata('login_id')) {
            redirect('User/login');
        }

        $user_id = $this->Cart_model->get_userid();

        $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        $this->load->model('Order_model');

        $data['orders'] = $this->Order_model->get_user_orders($user_id);
        $data['category'] = $this->Home_model->get_category();
        // ✅ form submit thay to model call karo
        if ($this->input->post()) {
            if ($this->User_model->user_info_update($user_id)) {
                $this->session->set_flashdata('success', 'Profile updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
            }
            redirect('User/profile');
        }

        $data['user_info'] = $this->User_model->user_info($user_id);

        $this->load->view('front/profile', $data);
    }




    public function update_image($user_id)
    {
        $this->load->model('User_model');

        if ($this->User_model->update_user_image($user_id)) {
            $this->session->set_flashdata('success', 'Profile image updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Image upload failed.');
        }

        redirect('User/profile');
    }



    public function update_password()
    {
        if (!$this->session->userdata('login_id')) {
            redirect('User/login');
        }

        $this->form_validation->set_rules('old_pass', 'Old Password', 'required|trim');
        $this->form_validation->set_rules('new_pass', 'New Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('con_new_pass', 'Confirm Password', 'required|trim|matches[new_pass]');

        if ($this->form_validation->run()) {
            $old_pass = $this->input->post('old_pass');
            $new_pass = $this->input->post('new_pass');
            $user_id  = $this->session->userdata('login_id');

            $result = $this->User_model->change_password($user_id, $old_pass, $new_pass);

            if ($result['status']) {
                $this->session->set_flashdata('success', 'Password Updated Successfully!');
            } else {
                $this->session->set_flashdata('error', 'Password Not Updated!');
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
        }

        redirect('User/profile');
    }




    // Delete Account Function
    public function delete_account()
    {
        // ચેક કરો કે user login છે કે નહીં
        if (!$this->session->userdata('login_id')) {
            redirect('User/login');
        }

        $user_id = $this->session->userdata('login_id');

        if ($this->input->post('confirm_delete') === 'DELETE') {
            $deleted = $this->User_model->delete_user_account($user_id);

            if ($deleted) {
                // સેશન destroy કરો
                $this->session->sess_destroy();

                $this->session->set_flashdata('success', 'Your account has been deleted successfully.');
                redirect('User/login');
            } else {
                $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                redirect('User/profile');
            }
        } else {
            redirect('User/profile');
        }
    }






    public function logout()
    {
        $this->session->sess_destroy('login_id');
        $this->session->sess_destroy('username');
        redirect('Home');
    }
}
