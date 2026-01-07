<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout_model extends CI_Model
{
    public function insert_order($order_data)
    {
        return $this->db->insert('orders', $order_data);
    }
}
