<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact_us_model extends CI_Model
{
    public function get_all_contact_us()
    {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('contact_us');
        return $query->result();
    }
}
