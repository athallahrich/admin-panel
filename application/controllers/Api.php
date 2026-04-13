<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * API Controller
 * 
 * Backend API otomatis untuk aplikasi user.
 * Mendukung:
 * - Routing by org_id: /api/org/{id}/{resource}
 * - Routing by slug:   /api/{slug}/{resource}
 * - Multi HTTP method (GET/POST/PUT/DELETE) berdasarkan konfigurasi admin
 * - Pagination standar untuk endpoint list
 */
class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper('url');
        
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function _send($data, $status = 200, $message = 'OK', $pagination = null) {
        http_response_code($status);
        $response = [
            'status'  => $status < 400,
            'code'    => $status,
            'message' => $message,
            'data'    => $data
        ];
        if ($pagination) {
            $response['pagination'] = $pagination;
        }
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private function _get_org($org_id) {
        $org = $this->Product_model->get_organization($org_id);
        if (!$org || !$org['is_active']) {
            $this->_send(null, 404, 'Organisasi tidak ditemukan atau tidak aktif');
            return false;
        }
        return $org;
    }

    private function _get_config($org) {
        return json_decode($org['app_config'], true) ?: [];
    }

    private function _check_method($config, $resource) {
        $allowed = $config['api_methods'][$resource] ?? ['GET'];
        $method = $_SERVER['REQUEST_METHOD'];
        if (!in_array($method, $allowed)) {
            $this->_send(null, 405, 'Method '.$method.' tidak diizinkan untuk resource '.$resource.'. Method yang tersedia: '.implode(', ', $allowed));
            return false;
        }
        return $method;
    }

    private function _get_json_input() {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?: [];
    }

    private function _pagination_params() {
        $page     = max(1, (int) ($this->input->get('page') ?: 1));
        $per_page = min(100, max(1, (int) ($this->input->get('per_page') ?: 10)));
        return [$page, $per_page];
    }

    private function _pagination_meta($page, $per_page, $total) {
        return [
            'current_page' => $page,
            'per_page'     => $per_page,
            'total'        => $total,
            'total_pages'  => (int) ceil($total / $per_page)
        ];
    }

    // =========================================================================
    // SLUG RESOLVER — Route: /api/{slug}/{resource}(/{id})
    // =========================================================================

    public function resolve($slug, $resource = null, $id = null) {
        if (!$resource) {
            $this->_send(null, 400, 'Resource wajib diisi. Contoh: /api/'.$slug.'/products');
            return;
        }

        $org = $this->Product_model->find_org_by_slug($slug);
        if (!$org || !$org['is_active']) {
            $this->_send(null, 404, 'Slug "'.$slug.'" tidak ditemukan. Pastikan slug API sudah dikonfigurasi di admin panel.');
            return;
        }

        // Dispatch to correct handler
        $valid_resources = ['dashboard', 'products', 'categories', 'config', 'image'];
        if (!in_array($resource, $valid_resources)) {
            $this->_send(null, 404, 'Resource "'.$resource.'" tidak tersedia. Resources: '.implode(', ', $valid_resources));
            return;
        }

        // Call the handler with org_id and optional id
        $this->$resource($org['id'], $id);
    }

    // =========================================================================
    // RESOURCE HANDLERS
    // =========================================================================

    /**
     * /dashboard — GET only
     */
    public function dashboard($org_id = null, $id = null) {
        if (!$org_id) { $this->_send(null, 400, 'org_id wajib diisi'); return; }
        
        $org = $this->_get_org($org_id);
        if (!$org) return;

        $config = $this->_get_config($org);
        $method = $this->_check_method($config, 'dashboard');
        if (!$method) return;

        $this->_send([
            'org_id'      => (int) $org['id'],
            'org_name'    => $org['shop_name'],
            'title'       => $config['dashboard_title'] ?? 'Selamat Datang di '.$org['shop_name'],
            'welcome'     => $config['dashboard_welcome'] ?? '',
            'menu_active' => (bool) ($config['menu_dashboard'] ?? true)
        ]);
    }

    /**
     * /config — GET only
     */
    public function config($org_id = null, $id = null) {
        if (!$org_id) { $this->_send(null, 400, 'org_id wajib diisi'); return; }
        
        $org = $this->_get_org($org_id);
        if (!$org) return;

        $config = $this->_get_config($org);
        $method = $this->_check_method($config, 'config');
        if (!$method) return;

        $this->_send([
            'org_id'   => (int) $org['id'],
            'org_name' => $org['shop_name'],
            'menus'    => [
                'dashboard' => (bool) ($config['menu_dashboard'] ?? true),
                'products'  => (bool) ($config['menu_products'] ?? true),
            ],
            'custom_content' => $config['app_content'] ?? null,
            'seo' => [
                'title'       => $config['seo_title'] ?? '',
                'description' => $config['seo_description'] ?? '',
                'keywords'    => $config['seo_keywords'] ?? '',
                'og_image'    => $config['seo_og_image'] ?? '',
                'robots'      => $config['seo_robots'] ?? 'index, follow'
            ]
        ]);
    }

    /**
     * /products — GET (paginated), POST, PUT/{id}, DELETE/{id}
     */
    public function products($org_id = null, $id = null) {
        if (!$org_id) { $this->_send(null, 400, 'org_id wajib diisi'); return; }
        
        $org = $this->_get_org($org_id);
        if (!$org) return;

        $config = $this->_get_config($org);
        $method = $this->_check_method($config, 'products');
        if (!$method) return;

        switch ($method) {
            case 'GET':
                if ($id) {
                    // GET /products/{id} — single product
                    $product = $this->Product_model->get_product_details($id);
                    if (!$product || $product['org_id'] != $org_id) {
                        $this->_send(null, 404, 'Produk tidak ditemukan');
                        return;
                    }
                    $this->_send($this->_clean_product($product));
                } else {
                    // GET /products — paginated list
                    list($page, $per_page) = $this->_pagination_params();
                    $total = $this->Product_model->count_products_by_org($org_id);
                    $products = $this->Product_model->get_products_paginated($org_id, $page, $per_page);
                    
                    $this->_send(
                        array_map([$this, '_clean_product'], $products),
                        200, 'OK',
                        $this->_pagination_meta($page, $per_page, $total)
                    );
                }
                break;

            case 'POST':
                $input = $this->_get_json_input();
                if (empty($input['name'])) {
                    $this->_send(null, 422, 'Field "name" wajib diisi');
                    return;
                }
                $prefix = strtoupper(substr($org['shop_name'], 0, 3));
                $random = strtoupper(substr(md5(uniqid()), 0, 5));
                $data = [
                    'org_id'       => $org_id,
                    'name'         => $input['name'],
                    'sku'          => $input['sku'] ?? $prefix.'-'.$random,
                    'category'     => $input['category'] ?? '',
                    'price'        => $input['price'] ?? 0,
                    'status'       => $input['status'] ?? 'Active',
                    'status_class' => ($input['status'] ?? 'Active') == 'Active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'
                ];
                $this->Product_model->insert_product($data);
                $new_id = $this->db->insert_id();
                
                if (!empty($input['image'])) {
                    $this->Product_model->save_product_image($new_id, $input['image']);
                }
                
                $this->_send($this->_clean_product(array_merge($data, ['id' => $new_id])), 201, 'Produk berhasil ditambahkan');
                break;

            case 'PUT':
                if (!$id) { $this->_send(null, 400, 'ID produk wajib diisi. Contoh: PUT /products/1'); return; }
                $existing = $this->Product_model->get_product_details($id);
                if (!$existing || $existing['org_id'] != $org_id) {
                    $this->_send(null, 404, 'Produk tidak ditemukan');
                    return;
                }
                $input = $this->_get_json_input();
                $data = array_filter([
                    'name'         => $input['name'] ?? null,
                    'sku'          => $input['sku'] ?? null,
                    'category'     => $input['category'] ?? null,
                    'price'        => $input['price'] ?? null,
                    'status'       => $input['status'] ?? null,
                ], function($v) { return $v !== null; });

                if (isset($input['image'])) {
                    $this->Product_model->save_product_image($id, $input['image']);
                }

                if (isset($data['status'])) {
                    $data['status_class'] = $data['status'] == 'Active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700';
                }
                $this->Product_model->update_product($id, $data);
                $this->_send(array_merge($this->_clean_product($existing), $data), 200, 'Produk berhasil diperbarui');
                break;

            case 'DELETE':
                if (!$id) { $this->_send(null, 400, 'ID produk wajib diisi. Contoh: DELETE /products/1'); return; }
                $existing = $this->Product_model->get_product_details($id);
                if (!$existing || $existing['org_id'] != $org_id) {
                    $this->_send(null, 404, 'Produk tidak ditemukan');
                    return;
                }
                $this->Product_model->delete_product($id);
                $this->_send(['id' => (int) $id], 200, 'Produk berhasil dihapus');
                break;
        }
    }

    /**
     * /categories — GET (paginated), POST, DELETE/{id}
     */
    public function categories($org_id = null, $id = null) {
        if (!$org_id) { $this->_send(null, 400, 'org_id wajib diisi'); return; }
        
        $org = $this->_get_org($org_id);
        if (!$org) return;

        $config = $this->_get_config($org);
        $method = $this->_check_method($config, 'categories');
        if (!$method) return;

        switch ($method) {
            case 'GET':
                if ($id) {
                    $cat = $this->Product_model->get_category($id);
                    if (!$cat || $cat['org_id'] != $org_id) {
                        $this->_send(null, 404, 'Kategori tidak ditemukan');
                        return;
                    }
                    $this->_send(['id' => (int)$cat['id'], 'name' => $cat['name']]);
                } else {
                    list($page, $per_page) = $this->_pagination_params();
                    $total = $this->Product_model->count_categories_by_org($org_id);
                    $categories = $this->Product_model->get_categories_paginated($org_id, $page, $per_page);
                    
                    $clean = array_map(function($c) {
                        return ['id' => (int) $c['id'], 'name' => $c['name']];
                    }, $categories);

                    $this->_send($clean, 200, 'OK', $this->_pagination_meta($page, $per_page, $total));
                }
                break;

            case 'POST':
                $input = $this->_get_json_input();
                if (empty($input['name'])) {
                    $this->_send(null, 422, 'Field "name" wajib diisi');
                    return;
                }
                $data = ['org_id' => $org_id, 'name' => $input['name']];
                $this->Product_model->insert_category($data);
                $this->_send(['name' => $input['name']], 201, 'Kategori berhasil ditambahkan');
                break;

            case 'DELETE':
                if (!$id) { $this->_send(null, 400, 'ID kategori wajib diisi. Contoh: DELETE /categories/1'); return; }
                $cat = $this->Product_model->get_category($id);
                if (!$cat || $cat['org_id'] != $org_id) {
                    $this->_send(null, 404, 'Kategori tidak ditemukan');
                    return;
                }
                $this->Product_model->delete_category($id);
        }
    }

    /**
     * /image/{id} — GET only
     */
    public function image($org_id = null, $id = null) {
        if (!$org_id || !$id) { $this->_send(null, 400, 'org_id dan id produk wajib diisi'); return; }
        $org = $this->_get_org($org_id);
        if (!$org) return;

        $img = $this->Product_model->get_product_image($id);
        if (!$img) {
            $this->_send(null, 404, 'Gambar tidak ditemukan');
            return;
        }

        $this->_send([
            'product_id' => (int) $id,
            'image' => $img['image_data']
        ]);
    }

    // =========================================================================
    // DATA CLEANERS
    // =========================================================================

    private function _clean_product($p) {
        return [
            'id'        => (int) ($p['id'] ?? 0),
            'name'      => $p['name'] ?? '',
            'sku'       => $p['sku'] ?? '',
            'category'  => $p['category'] ?? '',
            'price'     => (float) ($p['price'] ?? 0),
            'status'    => $p['status'] ?? '',
            'has_image' => isset($p['id']) ? ($this->Product_model->get_product_image($p['id']) ? true : false) : false
        ];
    }
}
