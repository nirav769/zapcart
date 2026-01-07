<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orders extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Orders_model'); // load model
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function index()
    {
        $data['orders'] = $this->Orders_model->get_all_orders();
        $this->load->view('admin/orders_show', $data);
    }

    // single order with items
    public function view($order_id)
    {
        $data['order'] = $this->Orders_model->get_order($order_id);
        $data['items'] = $this->Orders_model->get_order_items($order_id);
        $this->load->view('admin/order_view', $data);
    }

    // AJAX update status
    public function ajax_change_status()
    {
        $order_id   = $this->input->post('order_id');
        $new_status = $this->input->post('order_status');

        if ($order_id && $new_status !== null) {
            $this->Orders_model->update_order_status($order_id, $new_status);

            $statusLabels = [
                0 => 'Pending',
                1 => 'Confirmed',
                2 => 'Shipped',
                3 => 'Delivered',
                4 => 'Cancelled'
            ];
            $statusColors = [
                0 => 'warning',
                1 => 'info',
                2 => 'primary',
                3 => 'success',
                4 => 'danger'
            ];

            echo json_encode([
                'success' => true,
                'label'   => $statusLabels[$new_status],
                'color'   => $statusColors[$new_status]
            ]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    // cancel order manually
    public function cancel($order_id)
    {
        $this->Orders_model->update_order_status($order_id, 4);
        $this->session->set_flashdata('success', 'Order cancelled successfully!');
        redirect('orders');
    }
}
