<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription_model extends CI_Model {

    public function get_subscriptions($search = null) {
        $this->db->select('*');
        $this->db->from('subscriptions');
        if ($search) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('infrastructure', $search);
            $this->db->or_like('endpoint', $search);
            $this->db->group_end();
        }
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_subscription($data) {
        return $this->db->insert('subscriptions', $data);
    }

    public function delete_subscription($id) {
        $this->db->where('id', $id);
        return $this->db->delete('subscriptions');
    }
}
