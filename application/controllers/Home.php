<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        $this->load->library('session');

        if ($this->session->userdata('user_id')) {
        } else {
            $this->session->set_userdata('user_id', mt_rand(11111, 99999));
        }

        $this->load->helper('url');
        $this->load->model(['Home_model', 'Cart_model', 'Wishlist_model']);
    }
    public function index()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count'] = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);


        $data['category'] = $this->Home_model->get_category();
        // $data['subcategory'] = $this->Home_model->get_subcategory();
        $data['newproducts'] = $this->Home_model->get_product_newtype();
        $data['featuredproducts'] = $this->Home_model->get_product_featuredtype();
        $data['topsellerproducts'] = $this->Home_model->get_product_Topsellertype();
        $this->load->view('front/index', $data);
    }


    public function product_details($slug)
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        // Single product fetch
        $data['product'] = $this->Home_model->product_details($slug);
        if (!$data['product']) {
            show_404();
        }

        // All categories for header menu
        $data['category'] = $this->Home_model->get_category();

        // Current product category + subcategory
        $data['current_category']    = $this->Home_model->product_category($data['product']->category_id);
        $data['current_subcategory'] = $this->Home_model->product_subcategory($data['product']->sub_category_id);

        // ✅ Reviews data
        $this->load->model('Review_model');
        $data['reviews']        = $this->Review_model->get_reviews($data['product']->id);
        $data['avg_rating']     = $this->Review_model->get_avg_rating($data['product']->id);
        $data['total_reviews']  = $this->Review_model->get_total_reviews($data['product']->id);
        $data['rating_stats']   = $this->Review_model->get_rating_stats($data['product']->id);

        // Load product details view
        $this->load->view('front/product_details', $data);
    }



    public function terms()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        $this->load->view('front/terms', $data);
    }

    public function privacy()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        $this->load->view('front/privacy', $data);
    }
}
