<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home_model extends CI_Model
{

    public function get_category()
    {
        return $this->db->where('status', 1)->get('categories')->result();
    }

    public function  get_subcategory($id)
    {
        return $this->db->where(['cat_id' => $id, 'status' => 1])->get('subcategories')->result();
    }


    public function get_product_newtype()
    {
        return $this->db
            ->select('products.*, categories.cat_name') // category name include
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.status', 1)
            ->where('products.type', 'New')
            ->order_by('products.updated_on', 'DESC')
            ->limit(8)
            ->get()
            ->result();
    }


    public function get_product_featuredtype()
    {
        return $this->db
            ->select('products.*, categories.cat_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.status', 1)
            ->where('products.type', 'Featured')
            ->order_by('products.updated_on', 'DESC') // last updated first
            ->limit(8)
            ->get()
            ->result();
    }

    public function get_product_Topsellertype()
    {
        return $this->db
            ->select('products.*, categories.cat_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.status', 1)
            ->where('products.type', 'Top seller')
            ->order_by('products.updated_on', 'DESC') // last updated first
            ->limit(8)
            ->get()
            ->result();
    }


    public function product_details($slug)
    {
        return $this->db->where(['slug' => $slug, 'status' => 1])->get('products')->row();
    }
    public function product_category($cat_id)
    {
        return $this->db
            ->select('cat_name')
            ->where('id', $cat_id)
            ->get('categories')
            ->row();
    }



    public function product_subcategory($subcat_id)
    {
        return $this->db
            ->select('sub_cat_name')
            ->where('sub_cat_id', $subcat_id)
            ->get('subcategories')
            ->row();
    }

    public function get_cart_count($user_id)
    {
        return $this->db->where('user_id', $user_id)
            ->count_all_results('cart');
    }




    public function get_category_with_count()
    {
        // Select category id, name, and count of products in that category
        $this->db->select('c.id, c.cat_name, COUNT(p.id) as product_count');
        $this->db->from('categories c');

        // Left join with products table to count products per category
        $this->db->join('products p', 'p.category_id = c.id', 'left');

        // Group by category id to get counts per category
        $this->db->group_by('c.id');

        // Execute query and return result as array of objects
        return $this->db->get()->result();
    }
}
