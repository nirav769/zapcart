<?php
defined('BASEPATH') or exit('No direct script access allowed');

class About_us extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url']);
        $this->load->library(['session']);
        // Optional: counts/category header/footer માટે
        $this->load->model(['Cart_model', 'Home_model', 'Wishlist_model']);
    }

    public function index()
    {
        // Header counters (જો header માં use કરો છો તો)
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);
        $data['cart']           = $this->Cart_model->get_cart();
        $data['total']          = $this->Cart_model->get_total();
        $data['category']       = $this->Home_model->get_category();

        $this->load->view('front/about_us', $data);
    }
}
