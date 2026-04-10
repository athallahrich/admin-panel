<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Content_model extends CI_Model {

    public function get_hero_content() {
        return [
            'title' => 'Modern Solutions for The Digital Executive',
            'subtitle' => 'Architecting seamless digital ecosystems through precision engineering and editorial design standards. Join the next generation of creators.',
            'cta_label' => 'Get Started Now',
            'cta_link' => 'https://lander.admin/onboarding',
            'email' => 'curator@executive.digital',
            'phone' => '+1 (555) 0123-CURATE',
            'address' => '1200 Architecture Ave, Floor 14, Design District, NY',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB2ZVjepqHq6K45affhCZT-IzjbNEnLRqofHQmTdgdAFvJK08-Ld54bh5xpkpcdJDdn_OrwSZ8Zfl0QKDWUWKa7Q2VcHCQmjCgpdVeZP_myhhuWmIvQhmifgpaU_6HRdeHgNGvpL7pioyYTMt4lx3IOqGEwz-0cQA2Y4Dgphb0LPtkU8kEd17hUNaem_i1NwAaTRYyDSmXEnOLuAAhIbAEZ0tgPGsLPlkPdoRPvhb2rPBALGsSYLmfmcqOJfa86ULaP38c2FiueMMUT',
            'readiness_score' => 84,
            'search_indexing' => true,
            'social_cards' => false
        ];
    }
}
