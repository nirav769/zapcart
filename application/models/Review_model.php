<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Review_model extends CI_Model
{
    // Insert review
    public function insert_review($data)
    {
        return $this->db->insert('product_reviews', $data);
    }

    // ✅ Get approved reviews with user details
    public function get_reviews($product_id, $limit = null)
    {
        $this->db->select('product_reviews.*, 
                       users.first_name, 
                       users.last_name, 
                       users.email, 
                       users.user_image')
            ->from('product_reviews')
            ->join('users', 'users.user_id = product_reviews.user_id', 'left')
            ->where([
                'product_reviews.product_id' => $product_id,
                'product_reviews.status'     => 1
            ])
            ->order_by('product_reviews.id', 'DESC');

        if ($limit) {
            $this->db->limit($limit);
        }

        return $this->db->get()->result();
    }




    // ✅ Get average rating
    public function get_avg_rating($product_id)
    {
        $this->db->select_avg('rating');
        $this->db->where([
            'product_id' => $product_id,
            'status'     => 1
        ]);
        $row = $this->db->get('product_reviews')->row();
        return $row ? $row->rating : 0;
    }

    // ✅ Get total reviews
    public function get_total_reviews($product_id)
    {
        $this->db->where([
            'product_id' => $product_id,
            'status'     => 1
        ]);
        return $this->db->count_all_results('product_reviews');
    }

    // ✅ Get rating breakdown (1–5 stars)
    public function get_rating_stats($product_id)
    {
        return $this->db
            ->select('rating, COUNT(*) as total')
            ->where([
                'product_id' => $product_id,
                'status'     => 1
            ])
            ->group_by('rating')
            ->get('product_reviews')
            ->result();
    }
}
