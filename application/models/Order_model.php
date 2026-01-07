<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Product_model');
        date_default_timezone_set('Asia/Kolkata');
    }

    // 🔹 Update user billing details
    public function update_user_billing($user_id, $data)
    {
        $update = [
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'address'    => $data['address'],
            'city'       => $data['city'],
            'state'      => $data['state'],
            'pincode'    => $data['pincode'],
            'updated_on' => date('d-m-Y')
        ];
        return $this->db->where('user_id', $user_id)->update('users', $update);
    }

    // 🔹 Place order & update stock/sold
    public function place_order($user, $cart_items, $cart_total, $pay_mode = 'COD')
    {
        $order_id = rand(11111, 99999);
        $now = date('d M Y h:i A');
        $delivery_date = date('d M Y', strtotime('+' . rand(8, 10) . ' days'));

        // Order data
        $order = [
            'order_id'        => $order_id,
            'user_id'         => $user->user_id,
            'delivery_charge' => $cart_total['delivery'],
            'total'           => $cart_total['grandtotal'],
            'pay_mode'        => $pay_mode,
            'cust_name'       => $user->first_name . ' ' . $user->last_name,
            'cust_mobile'     => $user->phone,
            'cust_email'      => $user->email,
            'pincode'         => $user->pincode,
            'address'         => $user->address,
            'state'           => $user->state,
            'city'            => $user->city,
            'order_date'      => $now,
            'delivery_date'   => $delivery_date,
            'order_status'    => '1',
            'status'          => '1',
            'added_on'        => $now
        ];
        $this->db->insert('orders', $order);

        // Order items + update stock & sold
        foreach ($cart_items as $item) {
            $this->db->insert('order_items', [
                'order_id'   => $order_id,
                'pro_id'     => $item->pro_id,
                'pro_name'   => $item->pro_name,
                'pro_image'  => $item->pro_image,
                'pro_qty'    => $item->pro_qty,
                'pro_price'  => $item->pro_price,
                'slug'       => $item->slug,
                'added_on'   => $now
            ]);

            // Update stock and sold using Product_model
            $this->Product_model->update_stock($item->pro_id, $item->pro_qty);
        }

        // Empty user cart
        $this->db->where('user_id', $user->user_id)->delete('cart');

        return $order_id;
    }

    // 🔹 Get order with items
    public function get_order_with_items($order_id)
    {
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        if ($order) {
            $order->items = $this->db->where('order_id', $order_id)->get('order_items')->result();
        }
        return $order;
    }

    // 🔹 Get all orders of a user
    public function get_user_orders($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'DESC');
        $orders = $this->db->get('orders')->result();

        foreach ($orders as &$order) {
            $order->items = $this->db->where('order_id', $order->order_id)->get('order_items')->result();
        }
        return $orders;
    }

    // 🔹 Get single order details
    public function get_order_details($order_id)
    {
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        if ($order) $order->items = $this->db->where('order_id', $order_id)->get('order_items')->result();
        return $order;
    }
}
