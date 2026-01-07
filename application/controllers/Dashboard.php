<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Dashboard_model');

        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function index()
    {
        // Metrics
        $data['totalOrders'] = $this->Dashboard_model->get_total_orders();
        $data['pendingOrders'] = $this->Dashboard_model->get_orders_by_status('0');
        $data['confirmedOrders'] = $this->Dashboard_model->get_orders_by_status('1');
        $data['shippedOrders']   = $this->Dashboard_model->get_orders_by_status(2);
        $data['deliveredOrders'] = $this->Dashboard_model->get_orders_by_status('3');
        $data['cancelledOrders'] = $this->Dashboard_model->get_orders_by_status('4');

        $data['totalSales'] = $this->Dashboard_model->get_total_sales();
        $data['todaysSales'] = $this->Dashboard_model->get_todays_sales();
        $data['monthlySales'] = $this->Dashboard_model->get_monthly_sales_total();

        $data['totalCustomers'] = $this->Dashboard_model->get_total_customers();
        $data['lowStockProducts'] = $this->Dashboard_model->get_low_stock_products();

        // Latest Orders
        $data['latestOrders'] = $this->Dashboard_model->get_latest_orders();

        // Charts Data
        $salesChart = $this->Dashboard_model->get_monthly_sales();
        $data['salesLabels'] = json_encode(array_keys($salesChart));
        $data['salesData'] = json_encode(array_values($salesChart));

        $paymentModes = $this->Dashboard_model->get_payment_modes();
        $data['paymentLabels'] = json_encode(array_keys($paymentModes));
        $data['paymentData'] = json_encode(array_values($paymentModes));

        $orderStatus = $this->Dashboard_model->get_orders_status_counts();
        $data['orderStatusLabels'] = json_encode(array_keys($orderStatus));
        $data['orderStatusData'] = json_encode(array_values($orderStatus));

        // Top Products
        $data['topProducts'] = $this->Dashboard_model->get_top_products();

        // Recent Users
        $data['recentUsers'] = $this->Dashboard_model->get_recent_users();

        $this->load->view('admin/dashboard', $data);
    }
}
