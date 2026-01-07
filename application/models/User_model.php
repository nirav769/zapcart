<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    public function register($post)
    {
        $post['password'] = password_hash($post['password'], PASSWORD_BCRYPT);
        $post['user_id'] = mt_rand(11111, 99999);
        $post['status'] = 1;
        $post['ip'] = $_SERVER['REMOTE_ADDR'];
        $post['added_on'] = date('d-m-Y');

        return $this->db->insert('users', $post);
    }


    public function login($post)
    {
        $email =  $post['email'];
        $password =  $post['password'];

        $q = $this->db->where(['email' => $email, 'status' => 1])->get('users');
        if ($q->num_rows()) {
            $data =  $q->row();
            $db_password = $data->password;
            $user_id = $data->user_id;
            $username = $data->first_name;


            if (password_verify($password, $db_password)) {
                $this->session->set_userdata('login_id', $user_id);
                $this->session->set_userdata('username', $username);

                $this->db->where('user_id', $this->session->userdata('user_id'))->update('cart', ['user_id' => $user_id]);

                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }




    public function user_info($user_id)
    {
        return $this->db->where(['user_id' => $user_id, 'status' => 1])
            ->get('users')
            ->row();   // single record (object)
    }


    public function user_info_update($user_id)
    {
        // form data collect karo
        $data = [
            'first_name' => $this->input->post('first_name', TRUE),
            'last_name'  => $this->input->post('last_name', TRUE),
            'email'      => $this->input->post('email', TRUE),
            'phone'      => $this->input->post('phone', TRUE),
            'state'      => $this->input->post('state', TRUE),
            'city'       => $this->input->post('city', TRUE),
            'pincode'    => $this->input->post('pincode', TRUE),
            'address'    => $this->input->post('address', TRUE),
            'updated_on' => date('d-m-Y'),
        ];

        // update query
        return $this->db->where('user_id', $user_id)
            ->update('users', $data);
    }




    public function update_user_image($user_id)
    {
        $config = [
            'upload_path'   => FCPATH . 'uploads/users/',
            'allowed_types' => 'jpg|jpeg|png|gif',
            'max_size'      => 5120,
            'file_name'     => 'user_' . $user_id . '_' . time()
        ];

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('profile_image')) {
            $upload_data = $this->upload->data();
            $file_name   = $upload_data['file_name'];

            // જૂની ઈમેજ delete
            $old = $this->db->get_where('users', ['id' => $user_id])->row();
            if (!empty($old->user_image)) {
                $old_path = FCPATH . 'uploads/users/' . $old->user_image;
                if (is_file($old_path)) {
                    unlink($old_path);
                }
            }

            // DB update
            $this->db->where('id', $user_id)->update('users', [
                'user_image' => $file_name
            ]);

            return true;
        }

        return false; // upload fail
    }




    // User_model.php
    public function change_password($user_id, $old_pass, $new_pass)
    {
        // 1. DB માંથી user ની info લાવો
        $user = $this->db->where('user_id', $user_id)->get('users')->row();

        if (!$user) {
            return ['status' => false, 'msg' => 'User not found.'];
        }

        // 2. Check old password
        if (!password_verify($old_pass, $user->password)) {
            return ['status' => false, 'msg' => 'Old password is incorrect.'];
        }

        // 3. New password hash
        $hashed_new_pass = password_hash($new_pass, PASSWORD_BCRYPT);

        // 4. Update query
        $this->db->where('user_id', $user_id)
            ->update('users', ['password' => $hashed_new_pass, 'updated_on' => date('Y-m-d H:i:s')]);

        if ($this->db->affected_rows() > 0) {
            return ['status' => true, 'msg' => 'Password updated successfully.'];
        } else {
            return ['status' => false, 'msg' => 'Something went wrong.'];
        }
    }






    // Delete user account + profile image
    public function delete_user_account($user_id)
    {
        // 1. Get old user row
        $user = $this->db->get_where('users', ['user_id' => $user_id])->row();

        if ($user && !empty($user->user_image)) {
            $old_path = FCPATH . 'uploads/users/' . $user->user_image;

            // 2. Delete old image if exists
            if (is_file($old_path)) {
                unlink($old_path);
            }
        }

        // 3. Delete user row from table
        $this->db->where('user_id', $user_id);
        return $this->db->delete('users');
    }
}
