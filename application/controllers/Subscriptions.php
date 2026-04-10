<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscriptions extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Subscription_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['title'] = 'Subscriptions';
        $data['active_menu'] = 'subscriptions';
        $data['subscriptions'] = $this->Subscription_model->get_subscriptions();

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('subscriptions/index', $data);
        $this->load->view('partials/footer');
    }
}
