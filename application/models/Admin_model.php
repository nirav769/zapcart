<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_admin_by_id($id)
    {
        return $this->db->get_where('admins', ['id' => $id])->row();
    }

    public function update_admin($id, $data)
    {
        return $this->db->where('id', $id)->update('admins', $data);
    }

    public function delete_account($admin_id)
    {
        $this->db->where('id', $admin_id); // 'id' is your admin table primary key
        $this->db->delete('admins'); // 'admin' is your table name
    }

    public function update_password_by_id($id, $hashedPassword)
    {
        return $this->db->where('id', $id)->update('admins', ['password' => $hashedPassword]);
    }
}




// public function check_login($email, $password)
// {
//     $admin = $this->db->get_where('admins', ['email' => $email])->row_array();

//     if ($admin && password_verify($password, $admin['password'])) {
//         return $admin;
//     }

//     return false;
// }


// $email = $this->input->post('email');
// $this->db->where('email', $email);
// $exists = $this->db->get('admins')->row();

// if ($exists) {
//     $this->session->set_flashdata('error', 'The Email is Already Exist, Add New Email');
//     redirect('Auth/add_admin');
// }
