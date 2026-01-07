<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wishlist extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model(['Wishlist_model', 'Cart_model', 'Home_model']);
    }

    public function index()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
        $data['wishlist'] = $this->Wishlist_model->get_user_wishlist($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);
        $data['category'] = $this->Home_model->get_category();
        $this->load->view('front/wishlist', $data);
    }

    public function add()
    {
        $user_id = $this->Cart_model->get_userid();
        $pro_id = $this->input->post('pro_id');

        $result = $this->Wishlist_model->add_to_wishlist($user_id, $pro_id);

        echo json_encode($result);
    }

    public function remove($pro_id)
    {
        $user_id = $this->Cart_model->get_userid();

        $check = $this->Wishlist_model->remove_from_wishlist($pro_id, $user_id);

        if ($check) {
            $this->session->set_flashdata('success', 'Item removed from wishlist.');
        } else {
            $this->session->set_flashdata('error', 'Failed to remove item.');
        }

        redirect('Wishlist');
    }
}
