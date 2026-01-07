<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users_model extends CI_Model
{
    public function get_all_users()
    {
        return $this->db->order_by('id', 'DESC')->get('users')->result();
    }
}
