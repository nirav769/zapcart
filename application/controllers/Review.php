<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Review extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Review_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    // 📌 Review Submit (AJAX)
    public function submit()
    {
        $this->output->set_content_type('application/json');

        $user_id = $this->session->userdata('login_id');
        if (!$user_id) {
            return $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'You must be logged in to submit a review.'
            ]));
        }

        $this->form_validation->set_rules('rating', 'Rating', 'required|integer');
        $this->form_validation->set_rules('message', 'Review Message', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            return $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors())
            ]));
        }

        $data = [
            'product_id' => $this->input->post('product_id'),
            'user_id'    => $user_id,
            'rating'     => $this->input->post('rating'),
            'message'    => $this->input->post('message'),
            'status'     => 1, // Direct approve or keep 0 if you want admin approval
            'added_on'   => date('d-m-Y')
        ];

        if ($this->Review_model->insert_review($data)) {
            return $this->output->set_output(json_encode([
                'status' => 'success',
                'message' => 'Your review submitted successfully!'
            ]));
        } else {
            return $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Database insert failed.'
            ]));
        }
    }

    // 📌 Return reviews HTML (AJAX refresh)
    // Refresh recent 3 reviews only
    public function refresh_reviews($product_id)
    {
        $this->load->model('Review_model');

        // recent 3 reviews
        $data['reviews'] = $this->Review_model->get_reviews($product_id, 3);
        $data['avg_rating'] = $this->Review_model->get_avg_rating($product_id);
        $data['total_reviews'] = $this->Review_model->get_total_reviews($product_id);
        $data['rating_stats'] = $this->Review_model->get_rating_stats($product_id);

        // Load partial views
        $html = $this->load->view('front/partials/reviews_list', $data, TRUE);
        $summary = $this->load->view('front/partials/review_summary', $data, TRUE);

        echo json_encode([
            'html' => $html,
            'summary' => $summary
        ]);
    }
}
