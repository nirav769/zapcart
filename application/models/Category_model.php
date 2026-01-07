<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Category_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }


    function add_cat($data)
    {
        $data['added_on'] = date('d-m-Y');
        $data['cat_id'] = rand(11111, 99999);
        $data['slug'] = $this->slug($data['cat_name']);
        $insert = $this->db->insert('categories', $data);

        return $insert ? true : false;
    }

    public function slug($cat_name)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cat_name)));
        return $slug;
    }


    function get_all_categories()
    {
        // return $this->db->get('categories')->result_array();
        return $this->db->get('categories')->result();
    }



    function delete_category($cat_id)
    {
        $this->db->where('cat_id', $cat_id);
        return $this->db->delete('categories');
    }



    public function all_categories()
    {
        return $this->db->get('categories')->result();
    }

    public function get_cat_by_cat_id($cat_id)
    {
        return $this->db->where('cat_id', $cat_id)->get('categories')->row();
    }

    public function edit_category_by_cat_id($cat_id, $data)
    {
        $data['updated_on'] = date('d-m-Y');

        return $this->db->where('cat_id', $cat_id)->update('categories', $data);
    }
}




