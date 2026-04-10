-- Database Schema and Seed Data for admin_panel_jules

CREATE DATABASE IF NOT EXISTS admin_panel_jules;
USE admin_panel_jules;

-- 1. Organizations
CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    avatar TEXT,
    shop_name VARCHAR(255),
    link VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    app_config TEXT
);

-- 1.1 Organization Categories (Master Data)
CREATE TABLE IF NOT EXISTS org_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT,
    name VARCHAR(100),
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
);

INSERT INTO organizations (id, name, email, avatar, shop_name, link) VALUES 
(1, 'Marcus Vance', 'marcus@soniclabs.io', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC1gDdp3omLOE5wETy5jxccfs6B-wE3s8H3f5eOIG_3UjDF0MO96bXXOxr4-hdY3DzMDNQd8uvHc8RRHOGAnShieoAhr4xrNOpkAi-ZMk3nfuj-QS_oR_NG5Dc5LgqgYElxpCeXBj2LVzvFD96jdmLtJmLK7WkabkNnvoN_iyo75XL5jRgMlziJItM9m1ObDtf5GumA0CcDoo7REX32ZoN6I3QMzpWAicsJJhyVh-waAGV_ju6JdWyoeM6YpPh_20MljXUUm1fV7idx', 'Sonic Labs', 'lander.admin/sonic-labs'),
(2, 'Elara Sterling', 'e.sterling@aether.co', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAbo_ycli3Go2UQz_iTcvJiu2zSNk6uFUrx6orUMyWEFeJDvZQegIIruX3kvMrBQFcuy1811TZqRElEAPRkfzMxS9PIe-yqWAf2rjByOpimKLvmwsSUEdrunrguaq683Du4_wRI48nuteH8oqdMFw1pTtJMg_ZC2jWru0jTT-QrIL0qDR3DEeyEg9FGB4zcaf8_X7ekjXkllKNJcRySJ1Sw8V_OlvR94hHrQcepEdtTlqolkPqUzkxFNvLDkOqqjYMLyfMyoxoTuLOD', 'Aether Gear', 'lander.admin/aether'),
(3, 'Arthur Morgan', 'arthur@outlaw.dev', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVG_MfM0nfPcAoFqmX06-xEG9EVR5MKiDnvRoyHBukC90qbJFoCTh7w6hn0Gd7Li7y1HVaNibNYl5VoAJnuwX9Gnk5pypN3GFQnGQJjVho6oIVPQlDsWcjq5Ejzbs4Jm0eVP0Ma7ce-oe7IqvAOLiQzzOodzaSBD9TOm5kpM85U7h5_O3ox49_3VYaEqnsWl8uB37V-rX0VmXTt0TjRZQqIjPlszDxbenX_MH650N3Um0k5Y7QWvUWD_hiGus1eFNtkghAItuXhpTE', 'Frontier Systems', 'lander.admin/frontier');

-- 2. Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100),
    category VARCHAR(100),
    price DECIMAL(10, 2),
    status VARCHAR(50),
    status_class VARCHAR(100),
    description TEXT,
    brand VARCHAR(100),
    base_price DECIMAL(10, 2),
    stock INT,
    visibility TINYINT(1) DEFAULT 1,
    main_image TEXT,
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
);

INSERT INTO products (org_id, name, sku, category, price, status, status_class, description, brand, base_price, stock, visibility, main_image) VALUES 
(2, 'Aether X1 Drone', 'AE-X1-004', 'Robotics', 1299.00, 'Active', 'bg-green-100 text-green-700', 'High performance drone for surveillance.', 'Aether', 1299.00, 15, 1, 'https://lh3.googleusercontent.com/aida-public/AB6AXuD8FJb_JnzADUv9wCd6-yVqgfRBDvfTUV6xo1OYPtcsTKNmZlockgLAS35qiiFRU2Yb2-WQluwnJafl4yFJN6g-t4KtBNnCreOgEAd0ivW4RuoeKM4P_PdnW9EMsvFoXv4rUCpCYkvG3LbeMxCTELwSONb_ql90nm3OdS-vEOH5eRng5Z2yqBKkt-Op4MIGzd0pxmoPUYaAqlcUQPa4kRkI4eLvGa22RZr0a-VO7aWY4DaDra7QBAnCo-Xdse-Gx74DwYY73ByPRtyz'),
(2, 'Thermal Scanner S4', 'AE-TH-442', 'Optics', 450.00, 'Active', 'bg-green-100 text-green-700', 'Thermal scanning for structural analysis.', 'Aether', 450.00, 20, 1, ''),
(2, 'Signal Jammer Pro', 'AE-SJ-PRO', 'Security', 890.00, 'Low Stock', 'bg-amber-100 text-amber-700', 'Industry standard signal jamming.', 'Aether', 890.00, 2, 1, '');

-- 3. Subscriptions
CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    period VARCHAR(50),
    infrastructure VARCHAR(255),
    endpoint VARCHAR(255),
    bg_infrastructure VARCHAR(100),
    icon_infrastructure VARCHAR(100),
    svg_infrastructure TEXT,
    avatar TEXT
);

INSERT INTO subscriptions (name, email, period, infrastructure, endpoint, bg_infrastructure, icon_infrastructure, svg_infrastructure, avatar) VALUES 
('Jordan Davis', 'jordan@executive.io', '1 Year', 'Vercel Edge', 'arch-jordan-v1.vercel.app', 'bg-black', '', '<svg class="w-4 h-4 fill-white" viewbox="0 0 512 512"><path d="M256 0l256 256-256 256L0 256z"></path></svg>', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC7M6eXpW4Vp0k0i7z8-k8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e'),
('Sarah Miller', 's.miller@cloud.net', '6 Months', 'Netlify Global', 'sarah-arch-prod.netlify.app', 'bg-blue-500', 'cloud', '', 'SM'),
('Alex Chen', 'alex.chen@enterprise.com', '2 Years', 'AWS us-east-1', 'ec2-54-12-88-1.aws.com', 'bg-[#FF9900]', 'storage', '', 'AC');

-- 4. Settings
CREATE TABLE IF NOT EXISTS settings (
    `key` VARCHAR(100) PRIMARY KEY,
    `value` TEXT
);

INSERT INTO settings (`key`, `value`) VALUES 
('hero_title', 'Modern Solutions for The Digital Executive'),
('hero_subtitle', 'Architecting seamless digital ecosystems through precision engineering and editorial design standards. Join the next generation of creators.'),
('cta_label', 'Get Started Now'),
('cta_link', 'https://lander.admin/onboarding'),
('email', 'curator@executive.digital'),
('phone', '+1 (555) 0123-CURATE'),
('address', '1200 Architecture Ave, Floor 14, Design District, NY'),
('hero_image', 'https://lh3.googleusercontent.com/aida-public/AB6AXuB2ZVjepqHq6K45affhCZT-IzjbNEnLRqofHQmTdgdAFvJK08-Ld54bh5xpkpcdJDdn_OrwSZ8Zfl0QKDWUWKa7Q2VcHCQmjCgpdVeZP_myhhuWmIvQhmifgpaU_6HRdeHgNGvpL7pioyYTMt4lx3IOqGEwz-0cQA2Y4Dgphb0LPtkU8kEd17hUNaem_i1NwAaTRYyDSmXEnOLuAAhIbAEZ0tgPGsLPlkPdoRPvhb2rPBALGsSYLmfmcqOJfa86ULaP38c2FiueMMUT'),
('readiness_score', '84'),
('search_indexing', '1'),
('social_cards', '0');
