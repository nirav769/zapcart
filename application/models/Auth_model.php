<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function admin_add($data)
    {
        $data['added_on'] = date('d-m-Y');
        $data['status'] = 1;

        // Secure password using password_hash()
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $insert = $this->db->insert('admins', $data);
        return $insert ? true : false;
    }
    public function login($email)
    {
        return $this->db->get_where('admins', ['email' => $email, 'status' => 1])->row();
    }

    public function get_admin_by_id($id)
    {
        return $this->db->get_where('admins', ['id' => $id])->row();
    }
}
