<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model(['Cart_model', 'Home_model', 'Wishlist_model']);
    }

    public function index()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        $data['cart'] = $this->Cart_model->get_cart();
        $data['total'] = $this->Cart_model->get_total();
        $data['category'] = $this->Home_model->get_category();



        $this->load->view('front/cart', $data);
    }


    public function add_to_cart()
    {
        $post = $this->input->post();
        $check = $this->Cart_model->add_to_cart($post);

        if ($check) {
            // remove from wishlist if exists
            $this->Wishlist_model->remove_from_wishlist($post['pro_id'], $this->Cart_model->get_userid());

            $this->session->set_flashdata('success', 'Item has been moved to your cart.');
            redirect('Cart');
        } else {
            $this->session->set_flashdata('error', 'This item is already in your cart.');
            redirect('Wishlist');
        }
    }



    public function cart_update()
    {
        $post = $this->input->post();
        $check =   $this->Cart_model->cart_update($post);
        if ($check) {
            $this->session->set_flashdata('success', 'Cart updated successfully');
            redirect('Cart');
        } else {
            $this->session->set_flashdata('error', 'Cart Not updated');
            redirect('Cart');
        }
    }

    public function delete_product($pro_id)
    {
        $check =   $this->Cart_model->delete_product($pro_id);
        if ($check) {
            $this->session->set_flashdata('success', 'Item removed from your cart.');
            redirect('Cart');
        }
    }
}
