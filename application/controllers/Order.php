<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
        $this->load->model(['Cart_model', 'Home_model', 'Order_model', 'Product_model']);
    }

    // Place Order
    public function place_order()
    {
        $user_id    = $this->Cart_model->get_userid();
        $cart_items = $this->Cart_model->get_cart_items($user_id);
        $cart_total = $this->Cart_model->get_total();

        if (empty($cart_items)) {
            $this->session->set_flashdata('error', 'Your cart is empty!');
            redirect('Cart');
        }

        // Validation
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('address', 'Address', 'required|trim');
        $this->form_validation->set_rules('city', 'City', 'required|trim');
        $this->form_validation->set_rules('state', 'State', 'required|trim');
        $this->form_validation->set_rules('pincode', 'Postcode', 'required|numeric|min_length[6]|max_length[6]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]|max_length[10]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
            $data['cart_items'] = $cart_items;
            $data['cart_total'] = $cart_total;
            $data['user'] = $this->db->where('user_id', $user_id)->get('users')->row();
            $this->load->view('front/checkout', $data);
        } else {
            $post = $this->input->post();
            $this->Order_model->update_user_billing($user_id, $post);
            $user = $this->db->where('user_id', $user_id)->get('users')->row();
            $order_id = $this->Order_model->place_order($user, $cart_items, $cart_total, $post['payment'] ?? 'COD');
            $this->session->set_flashdata('success', 'Order placed successfully!');
            redirect('Order/success/' . $order_id);
        }
    }

    // Order Success
    public function success($order_id = null)
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
        $data['category'] = $this->Home_model->get_category();
        $messages = [
            "🎉 Thank you! Your order has been placed successfully.",
            "🚚 Your order is confirmed. You’ll get shipping updates soon.",
            "✅ Great choice! We’re processing your order.",
            "📦 Sit tight! Your package will be on its way shortly.",
            "🌟 Thanks for shopping with us! Delivery is on the way."
        ];
        $data['success_message'] = $messages[array_rand($messages)];
        if ($order_id) $data['order'] = $this->Order_model->get_order_with_items($order_id);
        $this->load->view('front/order_success', $data);
    }

    // Invoice Page
    public function invoice($order_id)
    {
        $data['order'] = $this->Order_model->get_order_details($order_id);
        if (!$data['order']) show_404();
        $this->load->view('front/invoice', $data);
    }
}
