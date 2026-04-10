<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper('url');
    }

    public function grid() {
        $data['title'] = 'Product Grid';
        $data['active_menu'] = 'products';
        $data['organizations'] = $this->Product_model->get_organizations();

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('products/grid', $data);
        $this->load->view('partials/footer');
    }

    public function edit($id = 1) {
        $data['title'] = 'Edit Product';
        $data['active_menu'] = 'products';
        $data['product'] = $this->Product_model->get_product_details($id);

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('products/edit', $data);
        $this->load->view('partials/footer');
    }
}
