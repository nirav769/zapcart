<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact_us extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Contact_us_model'); // load model
        if (!$this->session->userdata('admin_id')) {
            redirect('Auth/login');
        }
    }

    public function index()
    {
        $data['contactus'] = $this->Contact_us_model->get_all_contact_us();
        $this->load->view('admin/contact_us_show', $data);
    }
}
