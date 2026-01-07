<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subcategory_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }



    public function subcat_add($data)
    {
        $data['added_on'] = date('d-m-Y');
        $data['sub_cat_id'] = rand(11111, 99999);
        $data['slug'] = $this->slug($data['sub_cat_name']);
        $insert = $this->db->insert('subcategories', $data);
        return $insert ? true : false;
    }

    public function slug($subcat_name)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $subcat_name)));
        return $slug;
    }

    public function subcat_show()
    {
        $this->db->select('subcategories.*, categories.cat_name');
        $this->db->from('subcategories');
        $this->db->join('categories', 'categories.id = subcategories.cat_id', 'left');
        return $this->db->get()->result();
    }



    public function subcat_delete($subcat_id)
    {
        $this->db->where('sub_cat_id', $subcat_id);
        return $this->db->delete('subcategories');
    }




    public function get_subcategories_by_category($cat_id)
    {
        $this->db->where('cat_id', $cat_id);
        $this->db->where('status', 1);
        return $this->db->get('subcategories')->result();
    }





    public function get_subcategory_by_id($subcat_id)
    {
        return $this->db->where('sub_cat_id', $subcat_id)->get('subcategories')->row();
    }




    public function update_subcategory($subcat_id, $data)
    {
        $data['updated_on'] = date('d-m-Y');
        return $this->db->where('sub_cat_id', $subcat_id)->update('subcategories', $data);
    }
}
