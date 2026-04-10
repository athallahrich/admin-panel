<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscriptions extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Subscription_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        $search = $this->input->get('q');
        $data['title'] = 'Subscriptions';
        $data['active_menu'] = 'subscriptions';
        $data['subscriptions'] = $this->Subscription_model->get_subscriptions($search);

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('subscriptions/index', $data);
        $this->load->view('partials/footer');
    }

    public function store() {
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'period' => $this->input->post('period'),
            'infrastructure' => $this->input->post('infrastructure'),
            'endpoint' => $this->input->post('endpoint'),
            'bg_infrastructure' => 'bg-primary-container',
            'icon_infrastructure' => 'cloud',
            'avatar' => strtoupper(substr($this->input->post('name'), 0, 1))
        ];
        $this->Subscription_model->insert_subscription($data);
        $this->session->set_flashdata('success', 'Subscription added successfully!');
        redirect('subscriptions');
    }

    public function delete($id) {
        $this->Subscription_model->delete_subscription($id);
        $this->session->set_flashdata('success', 'Subscription deleted successfully!');
        redirect('subscriptions');
    }

    public function export_csv() {
        $subscriptions = $this->Subscription_model->get_subscriptions();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=subscriptions_'.date('Ymd').'.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, array('ID', 'Name', 'Email', 'Period', 'Infrastructure', 'Endpoint'));
        
        foreach ($subscriptions as $row) {
            fputcsv($output, array($row['id'], $row['name'], $row['email'], $row['period'], $row['infrastructure'], $row['endpoint']));
        }
        fclose($output);
    }
}
