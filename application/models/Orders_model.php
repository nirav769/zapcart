<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orders_model extends CI_Model
{
    // all orders
    public function get_all_orders()
    {
        return $this->db->order_by('id', 'DESC')->get('orders')->result();
    }

    // single order
    public function get_order($order_id)
    {
        return $this->db->where('order_id', $order_id)->get('orders')->row_array();
    }

    // order items
    public function get_order_items($order_id)
    {
        return $this->db->where('order_id', $order_id)->get('order_items')->result_array();
    }

    // update order_status
    public function update_order_status($order_id, $new_status)
    {
        return $this->db->where('order_id', $order_id)
            ->update('orders', ['order_status' => $new_status]);
    }
}
