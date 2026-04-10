<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Content extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Content_model');
        $this->load->helper('url');
    }

    public function settings() {
        $data['title'] = 'Content Settings';
        $data['active_menu'] = 'settings';
        $data['hero'] = $this->Content_model->get_hero_content();

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('content/settings', $data);
        $this->load->view('partials/footer');
    }
}
