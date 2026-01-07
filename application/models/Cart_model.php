<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    public function get_userid()
    {
        if (!empty($this->session->userdata('login_id'))) {
            return $this->session->userdata('login_id');
        } else {
            return $this->session->userdata('user_id');
        }
    }


    public function get_cart()
    {
        $q = $this->db->where(['user_id' => $this->get_userid()])->get('cart');

        if ($q->num_rows() > 0) {
            return $q->result();
        } else {
            return [];
        }
    }


    public function add_to_cart($post)
    {


        $exist = $this->db->where(['pro_id' => $post['pro_id'], 'user_id' => $this->get_userid()])->get('cart');

        if ($exist->num_rows()) {
            return false;
        } else {
            $q = $this->db->select('pro_name,selling_price,slug,pro_image')->where('pro_id', $post['pro_id'])->get('products')->row();

            if ($q) {


                $data['cart_id'] = mt_rand(11111, 99999);
                $data['user_id'] = $this->get_userid();
                $data['pro_id'] = $post['pro_id'];
                $data['pro_qty'] = $post['pro_qty'];
                $data['pro_name'] = $q->pro_name;
                $data['pro_price'] = $q->selling_price;
                $data['slug'] = $q->slug;
                $data['pro_image'] = $q->pro_image;
                $data['added_on'] = date('d-m-Y');

                $this->db->insert('cart', $data);
                return true;
            }
        }
    }


    public function cart_update($post)
    {
        $count = count($post['up_pro_id']);

        for ($i = 0; $i < $count; $i++) {
            $this->db->where([
                'pro_id'  => $post['up_pro_id'][$i],
                'user_id' => $this->get_userid()
            ])->update('cart', [
                'pro_qty'    => $post['up_qty'][$i],
                'updated_on' => date('d-m-Y')
            ]);
        }

        return true;
    }


    public function delete_product($pro_id)
    {
        $q = $this->db->where(['pro_id' => $pro_id, 'user_id' => $this->get_userid()])->delete('cart');
        if ($q) {
            return true;
        }
    }


    public function get_total()
    {
        $discount = 0;
        $delivery = 100; // Default delivery charge
        $q = $this->db->select('sum(pro_price * pro_qty) as total_price')->where(['user_id' => $this->get_userid()])->get('cart');

        if ($q->num_rows()) {
            $total = $q->row()->total_price;
            $discount_percent = 0;

            // Calculate discount based on subtotal
            if ($total >= 100000) {
                $discount_percent = 15;
                $discount = $total * 0.15;
            } elseif ($total >= 70000) {
                $discount_percent = 10;
                $discount = $total * 0.10;
            } elseif ($total >= 50000) {
                $discount_percent = 5;
                $discount = $total * 0.05;
            } elseif ($total >= 20000) {
                $discount_percent = 3;
                $discount = $total * 0.03;
            }

            // Set delivery charge to 0 if subtotal is over 19999
            if ($total > 19999) {
                $delivery = 0;
            }

            return array(
                'subtotal' => $total,
                'grandtotal' => ($total - $discount) + $delivery,
                'delivery' => $delivery,
                'discount' => $discount,
                'discount_percent' => $discount_percent
            );
        } else {
            return false;
        }
    }


    public function get_cart_count()
    {
        return $this->db->where('user_id', $this->get_userid())
            ->count_all_results('cart');
    }


    public function get_cart_items($user_id)
    {
        return $this->db->where('user_id', $user_id)->get('cart')->result();
    }
}
