<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function get_organizations() {
        return [
            [
                'id' => 1,
                'name' => 'Marcus Vance',
                'email' => 'marcus@soniclabs.io',
                'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC1gDdp3omLOE5wETy5jxccfs6B-wE3s8H3f5eOIG_3UjDF0MO96bXXOxr4-hdY3DzMDNQd8uvHc8RRHOGAnShieoAhr4xrNOpkAi-ZMk3nfuj-QS_oR_NG5Dc5LgqgYElxpCeXBj2LVzvFD96jdmLtJmLK7WkabkNnvoN_iyo75XL5jRgMlziJItM9m1ObDtf5GumA0CcDoo7REX32ZoN6I3QMzpWAicsJJhyVh-waAGV_ju6JdWyoeM6YpPh_20MljXUUm1fV7idx',
                'shop_name' => 'Sonic Labs',
                'link' => 'lander.admin/sonic-labs',
                'expanded' => false
            ],
            [
                'id' => 2,
                'name' => 'Elara Sterling',
                'email' => 'e.sterling@aether.co',
                'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAbo_ycli3Go2UQz_iTcvJiu2zSNk6uFUrx6orUMyWEFeJDvZQegIIruX3kvMrBQFcuy1811TZqRElEAPRkfzMxS9PIe-yqWAf2rjByOpimKLvmwsSUEdrunrguaq683Du4_wRI48nuteH8oqdMFw1pTtJMg_ZC2jWru0jTT-QrIL0qDR3DEeyEg9FGB4zcaf8_X7ekjXkllKNJcRySJ1Sw8V_OlvR94hHrQcepEdtTlqolkPqUzkxFNvLDkOqqjYMLyfMyoxoTuLOD',
                'shop_name' => 'Aether Gear',
                'link' => 'lander.admin/aether',
                'expanded' => true,
                'products' => [
                    ['name' => 'Aether X1 Drone', 'sku' => 'AE-X1-004', 'category' => 'Robotics', 'price' => 1299.00, 'status' => 'Active', 'status_class' => 'bg-green-100 text-green-700'],
                    ['name' => 'Thermal Scanner S4', 'sku' => 'AE-TH-442', 'category' => 'Optics', 'price' => 450.00, 'status' => 'Active', 'status_class' => 'bg-green-100 text-green-700'],
                    ['name' => 'Signal Jammer Pro', 'sku' => 'AE-SJ-PRO', 'category' => 'Security', 'price' => 890.00, 'status' => 'Low Stock', 'status_class' => 'bg-amber-100 text-amber-700'],
                ]
            ],
            [
                'id' => 3,
                'name' => 'Arthur Morgan',
                'email' => 'arthur@outlaw.dev',
                'avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVG_MfM0nfPcAoFqmX06-xEG9EVR5MKiDnvRoyHBukC90qbJFoCTh7w6hn0Gd7Li7y1HVaNibNYl5VoAJnuwX9Gnk5pypN3GFQnGQJjVho6oIVPQlDsWcjq5Ejzbs4Jm0eVP0Ma7ce-oe7IqvAOLiQzzOodzaSBD9TOm5kpM85U7h5_O3ox49_3VYaEqnsWl8uB37V-rX0VmXTt0TjRZQqIjPlszDxbenX_MH650N3Um0k5Y7QWvUWD_hiGus1eFNtkghAItuXhpTE',
                'shop_name' => 'Frontier Systems',
                'link' => 'lander.admin/frontier',
                'expanded' => false
            ]
        ];
    }

    public function get_product_details($id) {
        return [
            'id' => $id,
            'title' => 'Enterprise Workstation Pro-15',
            'description' => 'The Pro-15 offers unmatched performance for engineering and architectural workflows. Featuring a liquid-cooled chassis and the latest computational hardware.',
            'category' => 'Hardware & Computing',
            'brand' => 'Executive Tech',
            'base_price' => 2499.00,
            'discount_price' => 2199.00,
            'stock' => 42,
            'status' => 'Active',
            'visibility' => true,
            'main_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD8FJb_JnzADUv9wCd6-yVqgfRBDvfTUV6xo1OYPtcsTKNmZlockgLAS35qiiFRU2Yb2-WQluwnJafl4yFJN6g-t4KtBNnCreOgEAd0ivW4RuoeKM4P_PdnW9EMsvFoXv4rUCpCYkvG3LbeMxCTELwSONb_ql90nm3OdS-vEOH5eRng5Z2yqBKkt-Op4MIGzd0pxmoPUYaAqlcUQPa4kRkI4eLvGa22RZr0a-VO7aWY4DaDra7QBAnCo-Xdse-Gx74DwYY73ByPRtyz',
            'thumbnails' => [
                'https://lh3.googleusercontent.com/aida-public/AB6AXuDulvSke90Io0VeUlH_PGjapW0PaGcxBn_H49t4zfsK5RFHungGze0Q4l-MP_TkAKoByliVIlFdhYTWNRTY4ExWDxXagG1A-Oov1aizCx1-KAzw0zGfeqnqDpGXvSn8xyosu530pT5OA3SNo8TLlY2HPufzaIuDx3xjhhZ4x3CqUbjtAExMo6wNJyD1dIAsiNweCMQA2zE-MUPSy_Hs-I-TS_UcLsmhSwLN2ChpX0zArnyK0ykkOVf_BEE2P_1NT5EbsxM1O1oQyk20',
                'https://lh3.googleusercontent.com/aida-public/AB6AXuBN8_vnxffY4zV6RSpgvCTT4dsgsGW9ObkdlpbfdGCbhz4U1ickHIdrtXjUklHtq2jzn1se1uqYcsnXOfBpYDvDMcI-K1Pii2K0fJTGEW2cyvQsA-lAdyLVoJkEuB83ifZ9iBOS4sj50cmdO6plN1FJwlQiehC_UuQF0zo-Oq3ppg_mScebc9WLKB1SqS5McUjSD4S3J82pitTPzqi9oRr2GvWtoBvcy75hSwk8cSvWdRoTj6hYXmzH5j_5Lcc8IdRqQiNK9LmAJoFg'
            ]
        ];
    }
}
