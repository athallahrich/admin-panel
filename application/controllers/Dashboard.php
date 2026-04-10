<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->helper('url');
        
        // Cek bahasa dari session, default ke english
        $siteLang = $this->session->userdata('site_lang');
        if ($siteLang) {
            $this->lang->load('dashboard', $siteLang);
        } else {
            $this->lang->load('dashboard', 'english');
        }
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['active_menu'] = 'dashboard';
        $data['stats'] = $this->Dashboard_model->get_stats();
        $data['updates'] = $this->Dashboard_model->get_recent_updates();

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('partials/footer');
    }
}
