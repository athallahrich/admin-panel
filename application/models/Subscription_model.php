<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription_model extends CI_Model {

    public function get_subscriptions() {
        return [
            [
                'name' => 'Jordan Davis',
                'email' => 'jordan@executive.io',
                'period' => '1 Year',
                'infrastructure' => 'Vercel Edge',
                'endpoint' => 'arch-jordan-v1.vercel.app',
                'bg_infrastructure' => 'bg-black',
                'icon_infrastructure' => '',
                'svg_infrastructure' => '<svg class="w-4 h-4 fill-white" viewbox="0 0 512 512"><path d="M256 0l256 256-256 256L0 256z"></path></svg>',
                'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC7M6eXpW4Vp0k0i7z8-k8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e'
            ],
            [
                'name' => 'Sarah Miller',
                'email' => 's.miller@cloud.net',
                'period' => '6 Months',
                'infrastructure' => 'Netlify Global',
                'endpoint' => 'sarah-arch-prod.netlify.app',
                'bg_infrastructure' => 'bg-blue-500',
                'icon_infrastructure' => 'cloud',
                'svg_infrastructure' => '',
                'avatar' => 'SM'
            ],
            [
                'name' => 'Alex Chen',
                'email' => 'alex.chen@enterprise.com',
                'period' => '2 Years',
                'infrastructure' => 'AWS us-east-1',
                'endpoint' => 'ec2-54-12-88-1.aws.com',
                'bg_infrastructure' => 'bg-[#FF9900]',
                'icon_infrastructure' => 'storage',
                'svg_infrastructure' => '',
                'avatar' => 'AC'
            ]
        ];
    }
}
