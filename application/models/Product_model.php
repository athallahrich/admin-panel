<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function get_organizations($search = null) {
        $this->db->select('*');
        $this->db->from('organizations');
        if ($search) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('shop_name', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        $query = $this->db->get();
        $organizations = $query->result_array();

        foreach($organizations as &$org) {
            $org['expanded'] = false;
            $this->db->select('*');
            $this->db->from('products');
            $this->db->where('org_id', $org['id']);
            $product_query = $this->db->get();
            $org['products'] = $product_query->result_array();
        }

        return $organizations;
    }

    public function get_organization($id) {
        return $this->db->get_where('organizations', ['id' => $id])->row_array();
    }

    public function insert_organization($data) {
        return $this->db->insert('organizations', $data);
    }

    public function update_organization($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('organizations', $data);
    }

    public function delete_organization($id) {
        $this->db->where('id', $id);
        return $this->db->delete('organizations');
    }

    // Master Data: Categories
    public function get_org_categories($org_id) {
        $this->db->where('org_id', $org_id);
        return $this->db->get('org_categories')->result_array();
    }

    public function insert_category($data) {
        return $this->db->insert('org_categories', $data);
    }

    public function delete_category($id) {
        $this->db->where('id', $id);
        return $this->db->delete('org_categories');
    }

    // API Endpoints
    public function get_org_endpoints($org_id) {
        $this->db->where('org_id', $org_id);
        return $this->db->get('org_endpoints')->result_array();
    }

    public function get_endpoint($id) {
        return $this->db->get_where('org_endpoints', ['id' => $id])->row_array();
    }

    public function insert_endpoint($data) {
        return $this->db->insert('org_endpoints', $data);
    }

    public function update_endpoint($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('org_endpoints', $data);
    }

    public function delete_endpoint($id) {
        $this->db->where('id', $id);
        return $this->db->delete('org_endpoints');
    }

    // Product methods
    public function get_products_by_org($org_id) {
        $this->db->select('p.*, (pi.product_id IS NOT NULL) as has_image');
        $this->db->from('products p');
        $this->db->join('product_images pi', 'p.id = pi.product_id', 'left');
        $this->db->where('p.org_id', $org_id);
        return $this->db->get()->result_array();
    }

    public function get_product_details($id) {
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function insert_product($data) {
        return $this->db->insert('products', $data);
    }

    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    public function delete_product($id) {
        $this->db->where('product_id', $id);
        $this->db->delete('product_images'); // Cleanup images too
        
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }

    // Product Image methods
    public function get_product_image($product_id) {
        return $this->db->get_where('product_images', ['product_id' => $product_id])->row_array();
    }

    public function save_product_image($product_id, $image_data) {
        if (empty($image_data)) {
            $this->db->where('product_id', $product_id);
            return $this->db->delete('product_images');
        }

        $exists = $this->db->get_where('product_images', ['product_id' => $product_id])->num_rows() > 0;
        if ($exists) {
            $this->db->where('product_id', $product_id);
            return $this->db->update('product_images', ['image_data' => $image_data]);
        } else {
            return $this->db->insert('product_images', [
                'product_id' => $product_id,
                'image_data' => $image_data
            ]);
        }
    }

    // Slug-based org lookup
    public function find_org_by_slug($slug) {
        $orgs = $this->db->get('organizations')->result_array();
        foreach ($orgs as $org) {
            $config = json_decode($org['app_config'], true) ?: [];
            if (isset($config['api_base_slug']) && $config['api_base_slug'] === $slug) {
                return $org;
            }
        }
        return null;
    }

    // Paginated queries
    public function get_products_paginated($org_id, $page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $this->db->where('org_id', $org_id);
        $this->db->limit($per_page, $offset);
        return $this->db->get('products')->result_array();
    }

    public function count_products_by_org($org_id) {
        $this->db->where('org_id', $org_id);
        return $this->db->count_all_results('products');
    }

    public function get_categories_paginated($org_id, $page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $this->db->where('org_id', $org_id);
        $this->db->limit($per_page, $offset);
        return $this->db->get('org_categories')->result_array();
    }

    public function count_categories_by_org($org_id) {
        $this->db->where('org_id', $org_id);
        return $this->db->count_all_results('org_categories');
    }

    public function get_category($id) {
        return $this->db->get_where('org_categories', ['id' => $id])->row_array();
    }
}
