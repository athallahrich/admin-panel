<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Content extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Content_model');
        $this->load->helper('url');
        $this->load->library('session');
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

    public function save_settings() {
        $post = $this->input->post();
        if ($post) {
            $data = [
                'hero_title' => $this->input->post('hero_title'),
                'hero_subtitle' => $this->input->post('hero_subtitle'),
                'cta_label' => $this->input->post('cta_label'),
                'cta_link' => $this->input->post('cta_link'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address')
            ];
            $this->Content_model->update_settings($data);
            $this->session->set_flashdata('success', 'Settings updated successfully!');
        }
        redirect('content/settings');
    }
}
