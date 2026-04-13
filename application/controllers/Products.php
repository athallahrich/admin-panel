<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function grid() {
        $search = $this->input->get('q');
        $data['title'] = 'Organization Grid';
        $data['active_menu'] = 'products';
        $data['organizations'] = $this->Product_model->get_organizations($search);
        
        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('products/grid', $data);
        $this->load->view('partials/footer');
    }

    public function details($id) {
        $org = $this->Product_model->get_organization($id);
        if (!$org) {
            show_404();
        }

        // Parse app config
        $org['config'] = json_decode($org['app_config'], true) ?: ['menu_dashboard' => true, 'menu_products' => true];

        $data['title'] = $org['name'] . ' Details';
        $data['active_menu'] = 'products';
        $data['org'] = $org;
        
        // Fetch products for this org
        $data['products'] = $this->Product_model->get_products_by_org($id);
        
        // Fetch Master Data (Categories)
        $data['categories'] = $this->Product_model->get_org_categories($id);

        // Fetch API Endpoints
        $data['endpoints'] = $this->Product_model->get_org_endpoints($id);

        $this->load->view('partials/header', $data);
        $this->load->view('partials/sidebar', $data);
        $this->load->view('partials/topbar', $data);
        $this->load->view('products/details', $data);
        $this->load->view('partials/footer');
    }

    public function store_organization() {
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'shop_name' => $this->input->post('shop_name'),
            'link' => $this->input->post('link'),
            'avatar' => $this->input->post('avatar') ?: 'https://ui-avatars.com/api/?name='.urlencode($this->input->post('name')),
            'is_active' => 1,
            'app_config' => json_encode(['menu_dashboard' => true, 'menu_products' => true])
        ];
        $this->Product_model->insert_organization($data);
        $this->session->set_flashdata('success', 'Organization created successfully!');
        redirect('products/grid');
    }

    public function toggle_status($id) {
        $org = $this->Product_model->get_organization($id);
        if ($org) {
            $new_status = ($org['is_active'] == 1) ? 0 : 1;
            $this->Product_model->update_organization($id, ['is_active' => $new_status]);
            $this->session->set_flashdata('success', 'Status updated successfully!');
        }
        redirect('products/grid');
    }

    public function save_app_config($id) {
        $org = $this->Product_model->get_organization($id);
        $current_config = json_decode($org['app_config'], true) ?: [];

        $new_config = [
            'dashboard_title' => $this->input->post('dashboard_title'),
            'dashboard_welcome' => $this->input->post('dashboard_welcome'),
            'app_content' => $this->input->post('app_content')
        ];

        // Merge with current config to avoid data loss if some fields aren't in the form
        $final_config = array_merge($current_config, array_filter($new_config, function($val) {
            return $val !== null;
        }));

        // Handle SEO settings
        if ($this->input->post('save_global_settings')) {
            $seo_fields = ['seo_title', 'seo_description', 'seo_keywords', 'seo_og_image', 'seo_robots'];
            foreach ($seo_fields as $field) {
                $val = $this->input->post($field);
                if ($val !== null) {
                    $final_config[$field] = $val;
                }
            }
        }

        // Handle checkboxes explicitly since they don't POST if unchecked
        if ($this->input->post('save_global_settings')) {
            $final_config['menu_dashboard'] = $this->input->post('menu_dashboard') == '1';
            $final_config['menu_products'] = $this->input->post('menu_products') == '1';
        }

        // Handle API configuration
        if ($this->input->post('save_api_config')) {
            $slug = $this->input->post('api_base_slug');
            if ($slug) {
                // Sanitize slug: lowercase, alphanumeric + dashes only
                $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));
                $final_config['api_base_slug'] = $slug;
            }

            // Build api_methods from form checkboxes
            $resources = ['dashboard', 'products', 'categories', 'config'];
            $methods_map = [];
            foreach ($resources as $res) {
                $methods = $this->input->post('api_methods_'.$res);
                $methods_map[$res] = $methods ? $methods : ['GET'];
            }
            $final_config['api_methods'] = $methods_map;
        }

        $this->Product_model->update_organization($id, ['app_config' => json_encode($final_config)]);
        $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan!');
        
        $hash = $this->input->post('redirect_hash') ?: 'content';
        redirect('products/details/'.$id.'#'.$hash);
    }

    // Master Data Controllers
    public function add_category() {
        $org_id = $this->input->post('org_id');
        $data = [
            'org_id' => $org_id,
            'name' => $this->input->post('name')
        ];
        $this->Product_model->insert_category($data);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        redirect('products/details/'.$org_id.'#content');
    }

    public function delete_category($id, $org_id) {
        $this->Product_model->delete_category($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        redirect('products/details/'.$org_id.'#content');
    }

    // API Endpoint Controllers
    public function add_endpoint() {
        $org_id = $this->input->post('org_id');
        $data = [
            'org_id' => $org_id,
            'name' => $this->input->post('name'),
            'method' => $this->input->post('method'),
            'url' => $this->input->post('url'),
            'headers' => $this->input->post('headers'),
            'payload' => $this->input->post('payload')
        ];
        $this->Product_model->insert_endpoint($data);
        $this->session->set_flashdata('success', 'API Endpoint registered!');
        redirect('products/details/'.$org_id.'#api');
    }

    public function delete_endpoint($id, $org_id) {
        $this->Product_model->delete_endpoint($id);
        $this->session->set_flashdata('success', 'API Endpoint deleted!');
        redirect('products/details/'.$org_id.'#api');
    }

    public function test_endpoint() {
        $id = $this->input->post('id');
        $endpoint = $this->Product_model->get_endpoint($id);
        
        if (!$endpoint) {
            echo json_encode(['status' => 404, 'body' => 'Endpoint not found']);
            return;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint['url']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $endpoint['method']);
        
        // Headers
        $headers = [];
        $saved_headers = json_decode($endpoint['headers'], true);
        if (is_array($saved_headers)) {
            foreach ($saved_headers as $key => $val) {
                $headers[] = "$key: $val";
            }
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Payload
        if (in_array($endpoint['method'], ['POST', 'PUT', 'PATCH']) && !empty($endpoint['payload'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $endpoint['payload']);
        }

        $response = curl_exec($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        echo json_encode([
            'status' => $status_code,
            'body' => $response
        ]);
    }

    // Product methods
    public function store_product() {
        $org_id = $this->input->post('org_id');
        $image = $this->input->post('image');
        $data = [
            'org_id' => $org_id,
            'name' => $this->input->post('name'),
            'sku' => $this->input->post('sku'),
            'category' => $this->input->post('category'),
            'price' => $this->input->post('price'),
            'status' => $this->input->post('status'),
            'status_class' => $this->input->post('status') == 'Active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'
        ];
        $this->Product_model->insert_product($data);
        $id = $this->db->insert_id();

        if (!empty($image)) {
            $this->Product_model->save_product_image($id, $image);
        }

        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan!');
        redirect('products/details/'.$org_id.'#content');
    }

    public function update_product() {
        $id = $this->input->post('product_id');
        $org_id = $this->input->post('org_id');
        $image = $this->input->post('image');
        $data = [
            'name' => $this->input->post('name'),
            'sku' => $this->input->post('sku'),
            'category' => $this->input->post('category'),
            'price' => $this->input->post('price'),
            'status' => $this->input->post('status'),
            'status_class' => $this->input->post('status') == 'Active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'
        ];
        $this->Product_model->update_product($id, $data);
        
        $this->Product_model->save_product_image($id, $image);

        $this->session->set_flashdata('success', 'Produk berhasil diperbarui!');
        redirect('products/details/'.$org_id.'#content');
    }

    public function delete_product($id, $org_id) {
        $this->Product_model->delete_product($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus!');
        redirect('products/details/'.$org_id.'#content');
    }

    public function ajax_details($id) {
        $product = $this->Product_model->get_product_details($id);
        $img = $this->Product_model->get_product_image($id);
        $product['image'] = $img ? $img['image_data'] : null;
        echo json_encode($product);
    }

    public function image($id) {
        $img = $this->Product_model->get_product_image($id);
        if (!$img) {
            show_404();
        }
        
        // Basic detection of data type from Base64 string
        $data = $img['image_data'];
        if (preg_match('/^data:image\/(\w+);base64,/', $data, $type)) {
            $data = substr($data, strpos($data, ',') + 1);
            $data = base64_decode($data);
            $type = strtolower($type[1]);
        } else {
            // Fallback
            $data = base64_decode($data);
            $type = 'png';
        }

        header('Content-Type: image/'.$type);
        echo $data;
    }
}
