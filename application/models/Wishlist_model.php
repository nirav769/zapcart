<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wishlist_model extends CI_Model
{
    public function add_to_wishlist($user_id, $pro_id)
    {
        // check if already exists
        $exists = $this->db->get_where('wishlist', [
            'user_id' => $user_id,
            'pro_id'  => $pro_id
        ])->row();

        if ($exists) {
            return ['status' => 'exists', 'msg' => 'Already in wishlist'];
        }

        // fetch product details
        $product = $this->db->get_where('products', ['pro_id' => $pro_id])->row();

        if (!$product) {
            return ['status' => 'error', 'msg' => 'Product not found'];
        }

        $wishlist_id = rand(11111, 99999); // random id generate

        $data = [
            'wishlist_id' => $wishlist_id,
            'user_id'     => $user_id,
            'pro_id'      => $product->pro_id,
            'pro_name'    => $product->pro_name,
            'pro_price'   => $product->selling_price, // from products table
            'slug'        => $product->slug,
            'pro_image'   => $product->pro_image,
            'added_on'    => date("d-m-Y"),

        ];

        $this->db->insert('wishlist', $data);

        return ['status' => 'success', 'msg' => 'Added to wishlist'];
    }

    public function get_user_wishlist($user_id)
    {
        return $this->db->get_where('wishlist', ['user_id' => $user_id])->result();
    }

    public function get_wishlist_count($user_id)
    {
        return $this->db->where('user_id', $user_id)
            ->from('wishlist')
            ->count_all_results();
    }

    public function remove_from_wishlist($pro_id, $user_id)
    {
        return $this->db->where([
            'pro_id'  => $pro_id,
            'user_id' => $user_id
        ])->delete('wishlist');
    }

    
}
