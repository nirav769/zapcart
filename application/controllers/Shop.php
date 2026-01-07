<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
        $this->load->model(['Shop_model', 'Cart_model', 'Home_model', 'Wishlist_model']);
    }

    public function index()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        //  Default load with pagination
        $limit  = 12;
        $page   = 1;
        $offset = ($page - 1) * $limit;

        $data['products']       = $this->Shop_model->get_filtered_products([], [], [], 'default', $limit, $offset);
        $data['categories']     = $this->Home_model->get_category_with_count();
        $data['brands']         = $this->Shop_model->get_all_brands();
        $data['total_products'] = $this->Shop_model->get_filtered_products_count([], [], []);

        //  Pagination build for first load
        $pages = ceil($data['total_products'] / $limit);
        $pagination = '<ul class="pagination justify-content-center">';

        // First Button
        if ($page > 1) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="1">« First</a></li>';
        }

        // Ellipsis style page numbers
        $start = max(1, $page - 2);
        $end   = min($pages, $page + 2);

        if ($start > 1) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="1">1</a></li>';
            if ($start > 2) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            $pagination .= '<li class="page-item ' . $active . '"><a href="#" class="page-link" data-page="' . $i . '">' . $i . '</a></li>';
        }

        if ($end < $pages) {
            if ($end < $pages - 1) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="' . $pages . '">' . $pages . '</a></li>';
        }

        // Last Button
        if ($page < $pages) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="' . $pages . '">Last »</a></li>';
        }

        $pagination .= '</ul>';

        $data['pagination'] = $pagination;

        $this->load->view('front/shop', $data);
    }


    public function filter_products()
    {
        $prices     = $this->input->post('price');
        $categories = $this->input->post('category');
        $brands     = $this->input->post('brand');
        $sort       = $this->input->post('sort');
        $page       = $this->input->post('page');
        $limit      = 12;

        if (!$page || $page < 1) {
            $page = 1;
        }
        $offset = ($page - 1) * $limit;

        // products with limit
        $products = $this->Shop_model->get_filtered_products($prices, $categories, $brands, $sort, $limit, $offset);
        // total count for pagination
        $total_products = $this->Shop_model->get_filtered_products_count($prices, $categories, $brands);

        $output = '';
        if (!empty($products)) {
            foreach ($products as $product) {
                $output .= '
                <div class="col-xl-4 col-sm-6 infinite-item">
                    <div class="tp-product-item-2 mb-40">
                        <div class="tp-product-thumb-2 p-relative z-index-1 fix w-img">
                            <a href="' . base_url('product/' . $product->slug) . '">
                                <img src="' . base_url('uploads/products/' . $product->pro_image) . '" alt="' . htmlspecialchars($product->pro_name) . '" height="250px">
                            </a>
                        </div>
                        <div class="tp-product-content-2 pt-15">
                            <h3 class="tp-product-title-2">
                                <a href="' . base_url('product/' . $product->slug) . '">' . $product->pro_name . '</a>
                            </h3>
                            <div class="tp-product-price-wrapper-2">
                                <span style="font-size: 20px; font-weight: bold; color: #2556bfff;">
                                    ₹' . number_format($product->selling_price) . '
                                </span><br>
                                <span style="font-size: 14px; color: #666;">
                                    M.R.P: <del>₹' . number_format($product->mrp) . '</del>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>';
            }
        } else {
            $output = '<div class="col-12"><p>No products found!</p></div>';
        }

        // build pagination links
        $pages = ceil($total_products / $limit);
        $pagination = '<ul class="pagination justify-content-center">';

        // First Button
        if ($page > 1) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="1">« First</a></li>';
        }

        // Ellipsis style page numbers
        $start = max(1, $page - 1);
        $end   = min($pages, $page + 1);

        if ($start > 1) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="1">1</a></li>';
            if ($start > 2) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            $pagination .= '<li class="page-item ' . $active . '"><a href="#" class="page-link" data-page="' . $i . '">' . $i . '</a></li>';
        }

        if ($end < $pages) {
            if ($end < $pages - 1) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="' . $pages . '">' . $pages . '</a></li>';
        }

        // Last Button
        if ($page < $pages) {
            $pagination .= '<li class="page-item"><a href="#" class="page-link" data-page="' . $pages . '">Last »</a></li>';
        }

        $pagination .= '</ul>';

        //  Showing results text
        $start_count = ($total_products > 0) ? $offset + 1 : 0;
        $end_count   = min($offset + $limit, $total_products);
        $count_text = "Showing {$start_count} – {$end_count} of {$total_products} results";

        echo json_encode([
            'html'       => $output,
            'pagination' => $pagination,
            'count_text' => $count_text
        ]);
    }





    public function product_details($slug)
    {
        // product fetch karo slug thi
        $product = $this->Shop_model->get_product_by_slug($slug);

        if (!$product) {
            show_404();
        }

        // Load Review Model
        $this->load->model('Review_model');

        // Reviews Data
        $data['product']        = $product;
        $data['reviews'] = $this->Review_model->get_reviews($product->id, 3);
        $data['avg_rating']     = $this->Review_model->get_avg_rating($product->id);
        $data['total_reviews']  = $this->Review_model->get_total_reviews($product->id);
        $data['rating_stats']   = $this->Review_model->get_rating_stats($product->id);

        // cart & wishlist count
        $user_id                = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);

        // View load karo
        $this->load->view('front/product_details', $data);
    }
}
