<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation']); // <-- important
        $this->load->model(['Cart_model', 'Home_model', 'Wishlist_model', 'Contact_model']);
    }

    public function index()
    {
        $user_id = $this->Cart_model->get_userid();
        $data['cart_count']     = $this->Home_model->get_cart_count($user_id);
        $data['wishlist_count'] = $this->Wishlist_model->get_wishlist_count($user_id);
        $data['cart']           = $this->Cart_model->get_cart();
        $data['total']          = $this->Cart_model->get_total();
        $data['category']       = $this->Home_model->get_category();

        $this->load->view('front/contact', $data);
    }

    public function send()
    {
        // Validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('subject', 'Subject', 'required');
        $this->form_validation->set_rules('message', 'Message', 'required');

        if ($this->form_validation->run() == FALSE) {
            // ❌ Validation failed → reload view with errors (NO redirect)
            $this->index();
        } else {
            // ✅ Insert into DB
            $data = [
                'name'     => $this->input->post('name'),
                'email'    => strtolower($this->input->post('email')),
                'subject'  => $this->input->post('subject'),
                'message'  => $this->input->post('message'),
                'added_on' => date('d-m-Y')
            ];
            $this->Contact_model->insert_message($data);

            // Flash success
            $this->session->set_flashdata('success', 'Thank you for contacting us. We will get back to you soon!');
            redirect('contact');
        }
    }
}
