<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function get_total_orders()
    {
        return $this->db->count_all('orders');
    }

    public function get_orders_by_status($status)
    {
        return $this->db->where('order_status', $status)->count_all_results('orders');
    }

    public function get_total_sales()
    {
        $this->db->select_sum('total');
        $res = $this->db->get('orders')->row_array();
        return $res['total'] ?? 0;
    }

    public function get_todays_sales()
    {
        $today = date('d M Y'); // e.g., "27 Aug 2025"
        $this->db->select_sum('total');
        $this->db->like('order_date', $today); // partial match
        $res = $this->db->get('orders')->row_array();
        return $res['total'] ?? 0;
    }


    public function get_monthly_sales_total()
    {
        $month = date('m'); // current month (01-12)
        $year  = date('Y'); // current year (e.g., 2025)

        $this->db->select_sum('total');
        $this->db->like('order_date', date('M Y')); // match format "Aug 2025"
        $res = $this->db->get('orders')->row_array();

        return $res['total'] ?? 0;
    }


    public function get_total_customers()
    {
        return $this->db->count_all('users');
    }

    public function get_low_stock_products()
    {
        return $this->db->where('stock <=', 10)->count_all_results('products');
    }

    public function get_latest_orders()
    {
        $this->db->order_by('id', 'DESC');
        $this->db->limit(5);
        return $this->db->get('orders')->result_array();
    }

    public function get_monthly_sales()
    {
        $this->db->select("DATE_FORMAT(order_date,'%b') as month, SUM(total) as total");
        $this->db->group_by('month');
        $query = $this->db->get('orders')->result_array();
        $result = [];
        foreach ($query as $row) {
            $result[$row['month']] = $row['total'];
        }
        return $result;
    }

    public function get_payment_modes()
    {
        $this->db->select('pay_mode, COUNT(*) as count');
        $this->db->group_by('pay_mode');
        $query = $this->db->get('orders')->result_array();
        $result = [];
        foreach ($query as $row) {
            $result[$row['pay_mode']] = (int)$row['count'];
        }
        return $result;
    }

    public function get_orders_status_counts()
    {
        $this->db->select('order_status, COUNT(*) as count');
        $this->db->group_by('order_status');
        $query = $this->db->get('orders')->result_array();
        $result = [];
        $statusLabels = ['0' => 'Pending', '1' => 'Confirmed', '2' => 'Shipped', '3' => 'Delivered', '4' => 'Cancelled'];
        foreach ($query as $row) {
            $result[$statusLabels[$row['order_status']]] = (int)$row['count'];
        }
        return $result;
    }

    public function get_top_products()
    {
        $this->db->select('pro_name, SUM(pro_qty) as total_sold');
        $this->db->group_by('pro_name');
        $this->db->order_by('total_sold', 'DESC');
        $this->db->limit(5);
        return $this->db->get('order_items')->result_array();
    }

    public function get_recent_users()
    {
        $this->db->order_by('added_on', 'DESC');
        $this->db->limit(5);
        return $this->db->get('users')->result_array();
    }
}
