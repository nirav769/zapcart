<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact_model extends CI_Model
{
    public function insert_message($data)
    {
        return $this->db->insert('contact_us', $data);
    }
}
