<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop_model extends CI_Model
{
    public function get_all_products()
    {
        return $this->db
            ->select('products.*, subcategories.sub_cat_name')
            ->from('products')
            ->join('subcategories', 'subcategories.sub_cat_id = products.sub_category_id', 'left')
            ->where('products.status', 1)
            ->order_by('products.pro_id', 'DESC')
            ->get()
            ->result();
    }

    public function get_products_count()
    {
        return $this->db->where('status', 1)->count_all_results('products');
    }

    public function get_all_brands()
    {
        return $this->db->select('brand')
            ->from('products')
            ->where('status', 1)
            ->group_by('brand')
            ->order_by('brand', 'ASC')
            ->get()
            ->result();
    }

    //  Filtered products with pagination
    public function get_filtered_products($prices = [], $categories = [], $brands = [], $sort = null, $limit = 12, $offset = 0)
    {
        $this->db->select('products.*, subcategories.sub_cat_name')
            ->from('products')
            ->join('subcategories', 'subcategories.sub_cat_id = products.sub_category_id', 'left')
            ->where('products.status', 1);

        // Price filter
        if (!empty($prices)) {
            $this->db->group_start();
            foreach ($prices as $range) {
                list($min, $max) = explode('-', $range);
                $this->db->or_group_start()
                    ->where('CAST(products.selling_price AS UNSIGNED) >=', (int)$min)
                    ->where('CAST(products.selling_price AS UNSIGNED) <=', (int)$max)
                    ->group_end();
            }
            $this->db->group_end();
        }

        // Category filter
        if (!empty($categories)) {
            $this->db->where_in('products.category_id', $categories);
        }

        // Brand filter
        if (!empty($brands)) {
            $this->db->where_in('products.brand', $brands);
        }

        // Sorting
        if ($sort == "low_high") {
            $this->db->order_by('CAST(products.selling_price AS UNSIGNED)', 'ASC');
        } elseif ($sort == "high_low") {
            $this->db->order_by('CAST(products.selling_price AS UNSIGNED)', 'DESC');
        } elseif ($sort == "new") {
            $this->db->order_by('products.pro_id', 'DESC');
        } else {
            $this->db->order_by('products.pro_id', 'DESC'); // Default
        }

        return $this->db->limit($limit, $offset)->get()->result();
    }

    //  Count for pagination
    public function get_filtered_products_count($prices = [], $categories = [], $brands = [])
    {
        $this->db->from('products')->where('status', 1);

        if (!empty($prices)) {
            $this->db->group_start();
            foreach ($prices as $range) {
                list($min, $max) = explode('-', $range);
                $this->db->or_group_start()
                    ->where('CAST(selling_price AS UNSIGNED) >=', (int)$min)
                    ->where('CAST(selling_price AS UNSIGNED) <=', (int)$max)
                    ->group_end();
            }
            $this->db->group_end();
        }

        if (!empty($categories)) {
            $this->db->where_in('category_id', $categories);
        }

        if (!empty($brands)) {
            $this->db->where_in('brand', $brands);
        }

        return $this->db->count_all_results();
    }
}
