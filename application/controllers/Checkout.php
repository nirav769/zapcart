<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);

        if (!$this->session->userdata('login_id')) {
            redirect('User/login');
        }
        $this->load->model(['Cart_model', 'Checkout_model', 'Home_model', 'Wishlist_model']);
    }

    public function index()
    {
        $user_id = $this->Cart_model->get_userid();

        $data['cart_count']  = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);
        $data['category'] = $this->Home_model->get_category();
        $data['cart_items']  = $this->Cart_model->get_cart_items($user_id);
        $data['cart_total']  = $this->Cart_model->get_total();
        $data['user']        = $this->db->where('user_id', $user_id)->get('users')->row();

        // Validation Rules
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('address', 'Address', 'required|trim');
        $this->form_validation->set_rules('city', 'City', 'required|trim');
        $this->form_validation->set_rules('state', 'State', 'required|trim');
        $this->form_validation->set_rules('pincode', 'Postcode', 'required|numeric|min_length[6]|max_length[6]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]|max_length[10]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            // ❌ validation fail → reload form
            $this->load->view('front/checkout', $data);
        } else {
            // ✅ success → order place
            $this->place_order();
        }
    }

    public function place_order()
    {
        // order place logic here
        // Example only
        $order_data = [
            'first_name' => $this->input->post('first_name'),
            'last_name'  => $this->input->post('last_name'),
            'address'    => $this->input->post('address'),
            'city'       => $this->input->post('city'),
            'state'      => $this->input->post('state'),
            'pincode'    => $this->input->post('pincode'),
            'phone'      => $this->input->post('phone'),
            'email'      => $this->input->post('email'),
            'payment'    => $this->input->post('payment'),
            'user_id'    => $this->Cart_model->get_userid(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->Checkout_model->insert_order($order_data);

        $this->session->set_flashdata('success', '🎉 Your order has been placed successfully!');
        redirect('Order/success');
    }
}
