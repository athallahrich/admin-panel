<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function get_stats() {
        $total_products = $this->db->count_all('products');
        
        return [
            'total_products' => $total_products,
            'products_growth' => '+12%',
            'subscription_status' => 'Active - Professional',
            'days_remaining' => 24,
            'billing_date' => 'Oct 28, 2023',
            'monthly_visitors' => '42.8k',
            'visitors_growth' => '8.4%'
        ];
    }

    public function get_recent_updates() {
        return [
            [
                'product' => 'Nexus SaaS Landing',
                'type' => 'PRICE_UPDATE',
                'author' => 'A. Rivera',
                'timestamp' => '2 mins ago',
                'icon' => 'web',
                'bg' => '#e3dbfd',
                'color' => '#514d68',
                'label_class' => 'bg-primary-container text-on-primary-container'
            ],
            [
                'product' => 'E-Commerce Template',
                'type' => 'HERO_ASSET',
                'author' => 'M. Chen',
                'timestamp' => '45 mins ago',
                'icon' => 'image',
                'bg' => '#d3e4fe',
                'color' => '#435368',
                'label_class' => 'bg-surface-container-highest text-on-surface-variant'
            ],
            [
                'product' => 'Venture Portfolio',
                'type' => 'COPY_EDIT',
                'author' => 'System Bot',
                'timestamp' => '3 hours ago',
                'icon' => 'description',
                'bg' => '#dbe1ff',
                'color' => '#0053db',
                'label_class' => 'bg-secondary-container text-on-secondary-container'
            ]
        ];
    }
}
