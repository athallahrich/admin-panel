<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Content_model extends CI_Model {

    public function get_hero_content() {
        $settings = $this->db->get('settings')->result_array();
        $data = [];
        foreach ($settings as $setting) {
            $data[$setting['key']] = $setting['value'];
        }
        
        // Default values if empty
        return [
            'title' => isset($data['hero_title']) ? $data['hero_title'] : '',
            'subtitle' => isset($data['hero_subtitle']) ? $data['hero_subtitle'] : '',
            'cta_label' => isset($data['cta_label']) ? $data['cta_label'] : '',
            'cta_link' => isset($data['cta_link']) ? $data['cta_link'] : '',
            'email' => isset($data['email']) ? $data['email'] : '',
            'phone' => isset($data['phone']) ? $data['phone'] : '',
            'address' => isset($data['address']) ? $data['address'] : '',
            'hero_image' => isset($data['hero_image']) ? $data['hero_image'] : '',
            'readiness_score' => isset($data['readiness_score']) ? $data['readiness_score'] : 0,
            'search_indexing' => isset($data['search_indexing']) ? (bool)$data['search_indexing'] : true,
            'social_cards' => isset($data['social_cards']) ? (bool)$data['social_cards'] : false
        ];
    }

    public function update_settings($data) {
        foreach ($data as $key => $value) {
            $this->db->where('key', $key);
            $this->db->update('settings', ['value' => $value]);
        }
        return true;
    }
}
