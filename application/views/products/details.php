<div class="p-8 max-w-6xl mx-auto w-full group/detail">
    <!-- Breadcrumbs & Actions -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <nav class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
            <a href="<?php echo base_url('products/grid'); ?>" class="text-outline hover:text-primary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                Organisasi
            </a>
            <span class="text-outline/30">/</span>
            <span class="text-on-surface">Detail <?php echo $org['shop_name']; ?></span>
        </nav>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?php echo $org['is_active'] ? 'bg-green-100 text-green-700' : 'bg-error-100 text-error-700'; ?>">
                ● <?php echo $org['is_active'] ? 'Org Aktif' : 'Org Non-aktif'; ?>
            </span>
        </div>
    </div>

    <!-- Header Section -->
    <div class="relative mb-10 p-8 rounded-[2.5rem] bg-surface-container-low border border-outline-variant/10 overflow-hidden group">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-all duration-700"></div>
        <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
            <img class="w-24 h-24 rounded-3xl object-cover shadow-2xl border-4 border-surface" src="<?php echo $org['avatar']; ?>" alt="Avatar"/>
            <div class="text-center md:text-left flex-1">
                <h1 class="text-4xl font-black text-on-surface tracking-tight mb-2"><?php echo $org['name']; ?></h1>
                <p class="text-primary font-bold text-lg mb-1"><?php echo $org['shop_name']; ?></p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-4">
                    <span class="flex items-center gap-2 text-xs font-medium text-on-surface-variant">
                        <span class="material-symbols-outlined text-sm">mail</span>
                        <?php echo $org['email']; ?>
                    </span>
                    <span class="flex items-center gap-2 text-xs font-medium text-on-surface-variant">
                        <span class="material-symbols-outlined text-sm">link</span>
                        <?php echo $org['link']; ?>
                    </span>
                    <span class="flex items-center gap-2 text-xs font-medium text-on-surface-variant">
                        <span class="material-symbols-outlined text-sm">inventory_2</span>
                        <?php echo count($products); ?> Produk Terdaftar
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TAB NAVIGATION -->
    <div class="flex border-b border-outline-variant/20 mb-8 gap-10 overflow-x-auto no-scrollbar">
        <button onclick="switchTab('content')" id="tab-content" class="tab-btn pb-4 text-sm font-black uppercase tracking-[0.2em] border-b-4 border-transparent text-outline hover:text-primary transition-all relative">
            Manajemen Konten
            <span class="inline-flex items-center justify-center w-5 h-5 ml-2 bg-surface-container-high rounded text-[10px]">2 Menu</span>
        </button>
        <button onclick="switchTab('api')" id="tab-api" class="tab-btn pb-4 text-sm font-black uppercase tracking-[0.2em] border-b-4 border-transparent text-outline hover:text-primary transition-all relative">
            API Endpoints
            <span class="inline-flex items-center justify-center w-5 h-5 ml-2 bg-emerald-100 text-emerald-700 rounded text-[10px]">4</span>
        </button>
        <button onclick="switchTab('settings')" id="tab-settings" class="tab-btn pb-4 text-sm font-black uppercase tracking-[0.2em] border-b-4 border-transparent text-outline hover:text-primary transition-all">
            Pengaturan Menu 
        </button>
    </div>

    <!-- Tab Contents -->
    
    <!-- TAB 1: MANAJEMEN KONTEN (With Sub-Sidebar) -->
    <div id="content-content" class="tab-content animate-in fade-in slide-in-from-bottom-2 duration-500">
        <div class="flex flex-col lg:flex-row gap-8 min-h-[600px]">
            <!-- Sub-Sidebar (Menu Aplikasi User) -->
            <div class="w-full lg:w-64 flex flex-col gap-2">
                <div class="px-4 py-3 mb-2">
                    <p class="text-[10px] font-black text-outline uppercase tracking-[0.3em]">Menu Aplikasi</p>
                </div>
                <button onclick="switchSubTab('dashboard')" id="subtab-dashboard" class="subtab-btn group flex items-center gap-4 px-6 py-4 rounded-2xl transition-all hover:bg-surface-container-high text-left">
                    <div class="w-10 h-10 rounded-xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary/20 transition-all">
                        <span class="material-symbols-outlined text-xl">view_quilt</span>
                    </div>
                    <div>
                        <p class="text-sm font-black text-on-surface">Dashboard</p>
                        <p class="text-[10px] text-outline font-medium">Isi Landing Page</p>
                    </div>
                </button>
                <button onclick="switchSubTab('products_menu')" id="subtab-products_menu" class="subtab-btn group flex items-center gap-4 px-6 py-4 rounded-2xl transition-all hover:bg-surface-container-high text-left">
                    <div class="w-10 h-10 rounded-xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary/20 transition-all">
                        <span class="material-symbols-outlined text-xl">inventory_2</span>
                    </div>
                    <div>
                        <p class="text-sm font-black text-on-surface">Produk</p>
                        <p class="text-[10px] text-outline font-medium">Katalog & Kategori</p>
                    </div>
                </button>
                
                <div class="mt-8 p-6 rounded-3xl bg-surface-container-low/50 border border-outline-variant/10">
                    <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-2">💡 Tips</p>
                    <p class="text-xs text-outline leading-relaxed">Pilih menu di atas untuk mengatur konten yang akan tampil di aplikasi user.</p>
                </div>
            </div>

            <!-- Main Workspace Area -->
            <div class="flex-1 min-w-0">
                <div id="subcontent-dashboard" class="subtab-content hidden animate-in fade-in slide-in-from-right-4 duration-300">
                    <form action="<?php echo base_url('products/save_app_config/'.$org['id']); ?>" method="POST" class="space-y-6">
                        <input type="hidden" name="redirect_hash" value="content">
                        <div class="bg-surface-container-lowest rounded-[2.5rem] border border-outline-variant/10 p-8 shadow-sm">
                            <div class="flex justify-between items-center mb-8">
                                <h3 class="text-2xl font-black text-on-surface">Konten Dashboard</h3>
                                <button type="submit" class="px-6 py-3 bg-primary text-on-primary font-black rounded-xl text-[10px] uppercase tracking-widest shadow-xl shadow-primary/20 hover:scale-105 transition-all">
                                    Simpan Perubahan
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-6">
                                <div class="space-y-3">
                                    <label class="block text-xs font-black text-outline uppercase tracking-widest px-1">Judul Utama Dashboard</label>
                                    <input type="text" name="dashboard_title" value="<?php echo @$org['config']['dashboard_title'] ?: 'Selamat Datang di '.$org['shop_name']; ?>" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Contoh: Solusi Masa Depan Adalah Sekarang">
                                </div>
                                <div class="space-y-3">
                                    <label class="block text-xs font-black text-outline uppercase tracking-widest px-1">Deskripsi / Pesan Sambutan</label>
                                    <textarea name="dashboard_welcome" rows="4" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Masukkan ringkasan atau pesan selamat datang..."><?php echo @$org['config']['dashboard_welcome']; ?></textarea>
                                </div>
                                <div class="p-5 rounded-2xl bg-blue-50 border border-blue-100">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="material-symbols-outlined text-blue-600 text-lg">info</span>
                                        <p class="text-xs font-black text-blue-700 uppercase tracking-widest">API Otomatis Tersedia</p>
                                    </div>
                                    <p class="text-xs text-blue-600 font-mono">GET <?php echo base_url('api/org/'.$org['id'].'/dashboard'); ?></p>
                                    <p class="text-[10px] text-blue-500 mt-1">Data di atas akan otomatis tersaji melalui endpoint ini.</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- SUB-TAB: Produk Menu -->
                <div id="subcontent-products_menu" class="subtab-content hidden animate-in fade-in slide-in-from-right-4 duration-300 space-y-8">
                    <!-- Info: Auto API -->
                    <div class="p-5 rounded-2xl bg-blue-50 border border-blue-100">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="material-symbols-outlined text-blue-600 text-lg">info</span>
                            <p class="text-xs font-black text-blue-700 uppercase tracking-widest">API Otomatis Tersedia</p>
                        </div>
                        <p class="text-xs text-blue-600 font-mono">GET <?php echo base_url('api/org/'.$org['id'].'/products'); ?></p>
                        <p class="text-xs text-blue-600 font-mono mt-1">GET <?php echo base_url('api/org/'.$org['id'].'/categories'); ?></p>
                        <p class="text-[10px] text-blue-500 mt-2">Konten produk dan kategori di bawah otomatis tersaji melalui endpoint di atas.</p>
                    </div>

                    <!-- Inventory Table (Relocated) -->
                    <div class="bg-surface-container-lowest rounded-[2.5rem] border border-outline-variant/10 overflow-hidden shadow-sm">
                        <div class="px-8 py-6 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-low/30">
                            <div>
                                <h3 class="text-lg font-black text-on-surface">Inventory Management</h3>
                                <p class="text-[10px] text-outline font-medium">Kelola stok dan detail katalog produk anda</p>
                            </div>
                            <button onclick="openProductModal()" class="px-5 py-2.5 bg-primary text-on-primary font-bold text-xs rounded-xl shadow-lg shadow-primary/20 hover:bg-primary-dim transition-all flex items-center gap-2 uppercase tracking-widest">
                                <span class="material-symbols-outlined text-sm">add</span>
                                TAMBAH PRODUK
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-surface-container-low/50 border-b border-outline-variant/10">
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-outline">Info Produk</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-outline">SKU & Kategori</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-outline">Harga</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-outline">Status</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-outline text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/5">
                                    <?php if(empty($products)): ?>
                                    <tr>
                                        <td colspan="5" class="px-8 py-12 text-center text-outline italic text-sm">Belum ada produk untuk organisasi ini.</td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php foreach($products as $prod): ?>
                                    <tr class="hover:bg-surface-container-low/30 transition-colors group">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-primary/5 rounded-xl flex items-center justify-center text-primary">
                                                    <span class="material-symbols-outlined">package_2</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-on-surface"><?php echo $prod['name']; ?></p>
                                                    <p class="text-[10px] text-outline uppercase font-semibold"><?php echo $prod['sku']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="text-xs font-semibold text-on-surface-variant"><?php echo $prod['category']; ?></span>
                                        </td>
                                        <td class="px-8 py-5 font-headline font-bold text-sm text-primary">
                                            Rp <?php echo number_format($prod['price'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo $prod['status_class']; ?>">
                                                <?php echo strtoupper($prod['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button onclick="editProduct(<?php echo $prod['id']; ?>)" class="p-2 text-outline hover:text-primary hover:bg-primary/10 rounded-lg transition-all">
                                                    <span class="material-symbols-outlined text-lg">edit</span>
                                                </button>
                                                <button onclick="if(confirm('Hapus produk?')) window.location.href='<?php echo base_url('products/delete_product/'.$prod['id'].'/'.$org['id']); ?>'" class="p-2 text-outline hover:text-error hover:bg-error/10 rounded-lg transition-all">
                                                    <span class="material-symbols-outlined text-lg">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Master Data: Categories (Relocated) -->
                    <div class="bg-surface-container-lowest rounded-[2.5rem] border border-outline-variant/10 p-8 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="text-lg font-black text-on-surface">Master Data Kategori</h3>
                                <p class="text-[10px] text-outline font-medium">Atur kategori yang tersedia untuk katalog produk</p>
                            </div>
                            <button onclick="document.getElementById('catFormBlock').classList.toggle('hidden')" class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary/20 transition-all shadow-sm">
                                <span class="material-symbols-outlined">add</span>
                            </button>
                        </div>

                        <div id="catFormBlock" class="hidden mb-6 p-6 bg-surface-container-low rounded-3xl border border-outline-variant/20 animate-in slide-in-from-top-2 duration-200">
                            <form action="<?php echo base_url('products/add_category'); ?>" method="POST" class="flex gap-3">
                                <input type="hidden" name="org_id" value="<?php echo $org['id']; ?>">
                                <input type="text" name="name" class="flex-1 bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" placeholder="Nama Kategori Baru" required>
                                <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest shadow-lg shadow-primary/20">Tambah</button>
                            </form>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            <?php if(empty($categories)): ?>
                            <div class="col-span-full py-8 text-center bg-surface-container-low/30 rounded-3xl border border-dashed border-outline-variant/20">
                                <p class="text-xs text-outline italic">Kategori Master masih kosong.</p>
                            </div>
                            <?php endif; ?>
                            <?php foreach($categories as $cat): ?>
                            <div class="flex items-center justify-between p-4 bg-surface-container-low/50 rounded-2xl border border-outline-variant/5 hover:border-outline-variant/20 transition-all group">
                                <div class="flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                                    <span class="text-sm font-bold text-on-surface"><?php echo $cat['name']; ?></span>
                                </div>
                                <button onclick="if(confirm('Hapus kategori?')) window.location.href='<?php echo base_url('products/delete_category/'.$cat['id'].'/'.$org['id']); ?>'" class="text-outline opacity-0 group-hover:opacity-100 hover:text-error transition-all">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: API Endpoints (Grouped + Configurable) -->
    <?php
        $api_config = $org['config'] ?? [];
        $api_slug = $api_config['api_base_slug'] ?? '';
        $api_methods = $api_config['api_methods'] ?? [];
        $current_base = $api_slug ? base_url('api/'.$api_slug) : base_url('api/org/'.$org['id']);
        
        $method_colors = [
            'GET'    => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'POST'   => 'bg-blue-100 text-blue-700 border-blue-200',
            'PUT'    => 'bg-amber-100 text-amber-700 border-amber-200',
            'DELETE' => 'bg-red-100 text-red-700 border-red-200',
        ];
    ?>
    <div id="content-api" class="tab-content hidden animate-in fade-in slide-in-from-bottom-2 duration-500">
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-8">
            <div class="xl:col-span-3 space-y-8">
                <div>
                    <h3 class="text-2xl font-black text-on-surface">API Endpoints</h3>
                    <p class="text-sm text-outline font-medium mt-1">Kelola endpoint API yang disediakan untuk aplikasi user organisasi ini.</p>
                </div>

                <form action="<?php echo base_url('products/save_app_config/'.$org['id']); ?>" method="POST" id="apiConfigForm">
                    <input type="hidden" name="redirect_hash" value="api">
                    <input type="hidden" name="save_api_config" value="1">
                    
                    <!-- Custom Slug -->
                    <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-6 shadow-sm space-y-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-black text-on-surface">Kustom Base URL</p>
                                <p class="text-[10px] text-outline font-medium mt-0.5">Atur slug unik untuk base URL API organisasi ini</p>
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary font-black text-[10px] uppercase tracking-widest rounded-xl shadow-lg shadow-primary/20 hover:scale-105 transition-all">
                                Simpan Konfigurasi
                            </button>
                        </div>
                        
                        <div class="flex items-center gap-0 bg-surface-container-low rounded-2xl border border-outline-variant/20 overflow-hidden">
                            <span class="px-4 py-3.5 text-xs font-mono text-outline bg-surface-container-high/50 border-r border-outline-variant/20 whitespace-nowrap"><?php echo base_url('api/'); ?></span>
                            <input type="text" name="api_base_slug" id="apiSlugInput" value="<?php echo $api_slug; ?>" 
                                   class="flex-1 px-4 py-3.5 text-sm font-mono font-bold text-on-surface bg-transparent outline-none" 
                                   placeholder="contoh: sonic-labs" oninput="updateSlugPreview()">
                        </div>
                        
                        <div class="flex items-center gap-3 bg-emerald-50 rounded-xl px-4 py-3 border border-emerald-100">
                            <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black text-emerald-700 uppercase tracking-widest mb-0.5">URL Aktif</p>
                                <code id="slugPreview" class="text-xs font-mono text-emerald-600 break-all"><?php echo $current_base; ?></code>
                            </div>
                            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('slugPreview').textContent); this.textContent='✓'; setTimeout(() => this.textContent='Salin', 1500)" class="text-[10px] text-emerald-700 font-bold uppercase tracking-widest hover:underline">Salin</button>
                        </div>
                        <?php if ($api_slug): ?>
                        <div class="flex items-center gap-2 text-[10px] text-outline">
                            <span class="material-symbols-outlined text-sm">info</span>
                            URL default <code class="font-mono bg-surface-container-low px-1.5 py-0.5 rounded"><?php echo base_url('api/org/'.$org['id']); ?></code> juga tetap aktif.
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- GROUP: Menu Dashboard -->
                    <div class="mt-8">
                        <div class="flex items-center gap-3 mb-4 px-1">
                            <div class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-lg">view_quilt</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-on-surface uppercase tracking-widest">Menu Dashboard</h4>
                                <p class="text-[10px] text-outline">Endpoint untuk konten landing page</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 p-5 shadow-sm">
                                <div class="flex flex-col md:flex-row md:items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <code class="text-sm font-mono font-bold text-on-surface">/dashboard</code>
                                        <p class="text-[10px] text-outline mt-1">Judul, pesan sambutan, dan konfigurasi menu.</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <?php foreach(['GET'] as $m): $checked = in_array($m, $api_methods['dashboard'] ?? ['GET']); ?>
                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border <?php echo $method_colors[$m]; ?> cursor-pointer">
                                            <input type="checkbox" name="api_methods_dashboard[]" value="<?php echo $m; ?>" <?php echo $checked ? 'checked' : ''; ?> class="rounded w-3.5 h-3.5">
                                            <span class="text-[10px] font-black"><?php echo $m; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" onclick="testLocalAPI('/dashboard', 'GET')" class="px-4 py-2 bg-secondary text-on-secondary rounded-xl flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider hover:scale-105 active:scale-95 shadow-md whitespace-nowrap transition-all">
                                        <span class="material-symbols-outlined text-sm">play_arrow</span> Test
                                    </button>
                                </div>
                            </div>
                            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 p-5 shadow-sm">
                                <div class="flex flex-col md:flex-row md:items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <code class="text-sm font-mono font-bold text-on-surface">/config</code>
                                        <p class="text-[10px] text-outline mt-1">Visibilitas menu dan custom content.</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <?php foreach(['GET'] as $m): $checked = in_array($m, $api_methods['config'] ?? ['GET']); ?>
                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border <?php echo $method_colors[$m]; ?> cursor-pointer">
                                            <input type="checkbox" name="api_methods_config[]" value="<?php echo $m; ?>" <?php echo $checked ? 'checked' : ''; ?> class="rounded w-3.5 h-3.5">
                                            <span class="text-[10px] font-black"><?php echo $m; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" onclick="testLocalAPI('/config', 'GET')" class="px-4 py-2 bg-secondary text-on-secondary rounded-xl flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider hover:scale-105 active:scale-95 shadow-md whitespace-nowrap transition-all">
                                        <span class="material-symbols-outlined text-sm">play_arrow</span> Test
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GROUP: Menu Produk -->
                    <div class="mt-8">
                        <div class="flex items-center gap-3 mb-4 px-1">
                            <div class="w-8 h-8 rounded-xl bg-blue-500/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-blue-600 text-lg">inventory_2</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-on-surface uppercase tracking-widest">Menu Produk</h4>
                                <p class="text-[10px] text-outline">Endpoint untuk manajemen katalog & kategori</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 p-5 shadow-sm">
                                <div class="flex flex-col md:flex-row md:items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <code class="text-sm font-mono font-bold text-on-surface">/products</code>
                                        <p class="text-[10px] text-outline mt-1">CRUD produk — daftar (paginasi), tambah, ubah, hapus.</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <?php foreach(['GET','POST','PUT','DELETE'] as $m): $checked = in_array($m, $api_methods['products'] ?? ['GET']); ?>
                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border <?php echo $method_colors[$m]; ?> cursor-pointer hover:opacity-80 transition-opacity">
                                            <input type="checkbox" name="api_methods_products[]" value="<?php echo $m; ?>" <?php echo $checked ? 'checked' : ''; ?> class="rounded w-3.5 h-3.5">
                                            <span class="text-[10px] font-black"><?php echo $m; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" onclick="testLocalAPI('/products', 'GET')" class="px-4 py-2 bg-secondary text-on-secondary rounded-xl flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider hover:scale-105 active:scale-95 shadow-md whitespace-nowrap transition-all">
                                        <span class="material-symbols-outlined text-sm">play_arrow</span> Test
                                    </button>
                                </div>
                            </div>
                            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 p-5 shadow-sm">
                                <div class="flex flex-col md:flex-row md:items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <code class="text-sm font-mono font-bold text-on-surface">/categories</code>
                                        <p class="text-[10px] text-outline mt-1">Manajemen kategori — daftar (paginasi), tambah, hapus.</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <?php foreach(['GET','POST','DELETE'] as $m): $checked = in_array($m, $api_methods['categories'] ?? ['GET']); ?>
                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border <?php echo $method_colors[$m]; ?> cursor-pointer hover:opacity-80 transition-opacity">
                                            <input type="checkbox" name="api_methods_categories[]" value="<?php echo $m; ?>" <?php echo $checked ? 'checked' : ''; ?> class="rounded w-3.5 h-3.5">
                                            <span class="text-[10px] font-black"><?php echo $m; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" onclick="testLocalAPI('/categories', 'GET')" class="px-4 py-2 bg-secondary text-on-secondary rounded-xl flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider hover:scale-105 active:scale-95 shadow-md whitespace-nowrap transition-all">
                                        <span class="material-symbols-outlined text-sm">play_arrow</span> Test
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Response Format Doc -->
                <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-6 shadow-sm">
                    <h4 class="text-sm font-black text-on-surface mb-4">Format Response Standar</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-black text-outline uppercase tracking-widest mb-2">Single Resource</p>
                            <pre class="bg-slate-900 text-cyan-400 rounded-xl p-4 text-[10px] font-mono overflow-x-auto leading-relaxed">{
  "status": true,
  "code": 200,
  "message": "OK",
  "data": { <span class="text-slate-500">/* object */</span> }
}</pre>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-outline uppercase tracking-widest mb-2">List + Pagination</p>
                            <pre class="bg-slate-900 text-cyan-400 rounded-xl p-4 text-[10px] font-mono overflow-x-auto leading-relaxed">{
  "status": true,
  "code": 200,
  "data": [ <span class="text-slate-500">/* array */</span> ],
  "pagination": {
    "current_page": 1,
    "per_page": 10,
    "total": 25,
    "total_pages": 3
  }
}</pre>
                        </div>
                    </div>
                    <p class="text-[10px] text-outline mt-3">Parameter pagination: <code class="bg-surface-container-low px-1.5 py-0.5 rounded font-mono">?page=1&per_page=10</code></p>
                </div>
            </div>

            <!-- Right Side: Live Console -->
            <div class="xl:col-span-2">
                <div class="sticky top-8 space-y-4">
                    <h3 class="text-lg font-black text-on-surface flex items-center gap-2 px-2">
                        <span class="material-symbols-outlined text-status-active">terminal</span>
                        Live Console
                    </h3>
                    <div id="apiConsole" class="bg-slate-900 rounded-[2rem] border border-slate-800 p-6 min-h-[500px] flex flex-col relative overflow-hidden shadow-2xl">
                        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-cyan-500/50 to-transparent"></div>
                        <div id="consoleRequestInfo" class="hidden mb-4 pb-3 border-b border-white/5">
                            <p class="text-[9px] text-slate-500 uppercase tracking-widest mb-1">Request</p>
                            <code id="consoleRequestUrl" class="text-[11px] text-amber-400 font-mono break-all"></code>
                        </div>
                        <div id="consolePlaceholder" class="flex-1 flex flex-col items-center justify-center text-center opacity-40">
                            <span class="material-symbols-outlined text-4xl text-slate-400 mb-4 animate-pulse">sensors</span>
                            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-black">Klik "Test" untuk mencoba</p>
                            <p class="text-[9px] text-slate-600 mt-2">Response API akan ditampilkan di sini</p>
                        </div>
                        <div id="consoleLoading" class="hidden flex-1 flex flex-col items-center justify-center">
                            <div class="w-8 h-8 border-4 border-cyan-500/20 border-t-cyan-500 rounded-full animate-spin"></div>
                            <p class="text-[10px] text-cyan-500 uppercase tracking-[0.2em] font-black mt-4">Mengeksekusi Request</p>
                        </div>
                        <div id="consoleOutput" class="hidden flex-1 flex flex-col h-full font-mono text-[11px]">
                            <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/5">
                                <span id="respStatus" class="px-2 py-0.5 rounded bg-green-500/10 text-green-500 font-bold">200 OK</span>
                                <span class="text-white/20 text-[9px]">TIME: <span id="respTime">--</span>ms</span>
                            </div>
                            <div class="flex-1 overflow-auto custom-scrollbar">
                                <pre id="respBody" class="text-cyan-400/90 whitespace-pre-wrap break-all leading-relaxed"></pre>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-white/5 flex items-center justify-between">
                            <div class="flex gap-1.5">
                                <div class="w-2 h-2 rounded-full bg-red-500/50"></div>
                                <div class="w-2 h-2 rounded-full bg-amber-500/50"></div>
                                <div class="w-2 h-2 rounded-full bg-green-500/50"></div>
                            </div>
                            <button onclick="clearConsole()" class="text-[10px] text-slate-500 font-bold uppercase hover:text-white transition-colors">Bersihkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


                        'icon'    => 'view_quilt',
                        'color'   => 'emerald'
                    ],
                    [
                        'method'  => 'GET',
                        'path'    => '/products',
                        'name'    => 'Daftar Produk',
                        'desc'    => 'Mengambil seluruh produk beserta SKU, kategori, harga, dan status.',
                        'icon'    => 'inventory_2',
                        'color'   => 'blue'
                    ],
                    [
                        'method'  => 'GET',
                        'path'    => '/categories',
                        'name'    => 'Daftar Kategori',
                        'desc'    => 'Mengambil seluruh kategori produk yang terdaftar di master data.',
                        'icon'    => 'category',
                        'color'   => 'violet'
                    ],
                    [
                        'method'  => 'GET',
                        'path'    => '/config',
                        'name'    => 'Konfigurasi Aplikasi',
                        'desc'    => 'Mengambil pengaturan visibilitas menu dan custom content.',
                        'icon'    => 'settings',
                        'color'   => 'amber'
                    ]
                ];
                ?>

                <div class="space-y-4">
                    <?php foreach($api_endpoints as $ep): ?>
                    <div class="bg-surface-container-lowest border border-outline-variant/10 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:shadow-primary/5 transition-all group">
                        <div class="p-6 flex flex-col md:flex-row items-start md:items-center gap-5">
                            <div class="w-12 h-12 rounded-2xl bg-<?php echo $ep['color']; ?>-50 flex items-center justify-center text-<?php echo $ep['color']; ?>-600 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined"><?php echo $ep['icon']; ?></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 mb-1">
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-black"><?php echo $ep['method']; ?></span>
                                    <code class="text-sm font-mono font-bold text-on-surface"><?php echo $ep['path']; ?></code>
                                </div>
                                <p class="text-xs text-outline font-medium"><?php echo $ep['desc']; ?></p>
                            </div>
                            <button onclick="testLocalAPI('<?php echo $ep['path']; ?>')" class="px-5 py-3 bg-secondary text-on-secondary rounded-2xl flex items-center gap-2 text-[10px] font-black uppercase tracking-widest transition-all hover:scale-105 active:scale-95 shadow-lg shadow-secondary/10 whitespace-nowrap">
                                <span class="material-symbols-outlined text-sm">play_arrow</span>
                                Test
                            </button>
                        </div>
                        <!-- Collapsible URL -->
                        <div class="px-6 pb-5">
                            <div class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-2.5">
                                <span class="material-symbols-outlined text-outline text-sm">language</span>
                                <code class="text-[11px] font-mono text-outline flex-1 truncate"><?php echo base_url('api/org/'.$org['id'].$ep['path']); ?></code>
                                <button onclick="navigator.clipboard.writeText('<?php echo base_url('api/org/'.$org['id'].$ep['path']); ?>'); this.innerHTML='<span class=\'material-symbols-outlined text-sm\'>check</span>'; setTimeout(() => this.innerHTML='<span class=\'material-symbols-outlined text-sm\'>content_copy</span>', 1500)" class="text-outline hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-sm">content_copy</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Response Format Info -->
                <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-6 shadow-sm">
                    <h4 class="text-sm font-black text-on-surface mb-4">Format Response Standar</h4>
                    <pre class="bg-slate-900 text-cyan-400 rounded-2xl p-6 text-xs font-mono overflow-x-auto leading-relaxed">{
    "status": true,
    "code": 200,
    "message": "OK",
    "data": {
        "org_id": <?php echo $org['id']; ?>,
        "org_name": "<?php echo $org['shop_name']; ?>",
        ... <span class="text-slate-500">// data spesifik per endpoint</span>
    }
}</pre>
                </div>
            </div>

            <!-- Right Side: Live Console -->
            <div class="lg:col-span-2">
                <div class="sticky top-8 space-y-4">
                    <h3 class="text-lg font-black text-on-surface flex items-center gap-2 px-2">
                        <span class="material-symbols-outlined text-status-active">terminal</span>
                        Live Console
                    </h3>
                    <div id="apiConsole" class="bg-slate-900 rounded-[2rem] border border-slate-800 p-6 min-h-[500px] flex flex-col relative overflow-hidden shadow-2xl">
                        <!-- Console Header Glow -->
                        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-cyan-500/50 to-transparent"></div>
                        
                        <!-- Request info bar -->
                        <div id="consoleRequestInfo" class="hidden mb-4 pb-3 border-b border-white/5">
                            <p class="text-[9px] text-slate-500 uppercase tracking-widest mb-1">Request</p>
                            <code id="consoleRequestUrl" class="text-[11px] text-amber-400 font-mono break-all"></code>
                        </div>

                        <div id="consolePlaceholder" class="flex-1 flex flex-col items-center justify-center text-center opacity-40">
                            <span class="material-symbols-outlined text-4xl text-slate-400 mb-4 animate-pulse">sensors</span>
                            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-black">Klik "Test" untuk mencoba</p>
                            <p class="text-[9px] text-slate-600 mt-2">Response API akan ditampilkan di sini</p>
                        </div>

                        <div id="consoleLoading" class="hidden flex-1 flex flex-col items-center justify-center">
                            <div class="w-8 h-8 border-4 border-cyan-500/20 border-t-cyan-500 rounded-full animate-spin"></div>
                            <p class="text-[10px] text-cyan-500 uppercase tracking-[0.2em] font-black mt-4">Mengeksekusi Request</p>
                        </div>

                        <div id="consoleOutput" class="hidden flex-1 flex flex-col h-full font-mono text-[11px]">
                            <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/5">
                                <span id="respStatus" class="px-2 py-0.5 rounded bg-green-500/10 text-green-500 font-bold">200 OK</span>
                                <span class="text-white/20 text-[9px]">TIME: <span id="respTime">--</span>ms</span>
                            </div>
                            <div class="flex-1 overflow-auto custom-scrollbar">
                                <pre id="respBody" class="text-cyan-400/90 whitespace-pre-wrap break-all leading-relaxed"></pre>
                            </div>
                        </div>

                        <!-- Console UI Footer -->
                        <div class="mt-4 pt-4 border-t border-white/5 flex items-center justify-between">
                            <div class="flex gap-1.5">
                                <div class="w-2 h-2 rounded-full bg-red-500/50"></div>
                                <div class="w-2 h-2 rounded-full bg-amber-500/50"></div>
                                <div class="w-2 h-2 rounded-full bg-green-500/50"></div>
                            </div>
                            <button onclick="clearConsole()" class="text-[10px] text-slate-500 font-bold uppercase hover:text-white transition-colors">Bersihkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: APP SETTINGS (Global) -->
    <div id="content-settings" class="tab-content hidden animate-in fade-in slide-in-from-bottom-2 duration-500">
        <form action="<?php echo base_url('products/save_app_config/'.$org['id']); ?>" method="POST" class="space-y-8">
            <input type="hidden" name="redirect_hash" value="settings">
            <input type="hidden" name="save_global_settings" value="1">
            <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-8 shadow-sm">
                <h3 class="text-xl font-black text-on-surface mb-8">Visibilitas Fitur Utama</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl bg-surface-container-low border border-outline-variant/10 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined">dashboard</span>
                            </div>
                            <div>
                                <p class="text-sm font-black uppercase tracking-widest text-on-surface">Menu Dashboard</p>
                                <p class="text-[10px] text-outline font-medium">Aktifkan/nonaktifkan menu utama statistik</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="menu_dashboard" value="1" class="sr-only peer" <?php echo @$org['config']['menu_dashboard'] ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>

                    <div class="p-6 rounded-2xl bg-surface-container-low border border-outline-variant/10 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined">inventory_2</span>
                            </div>
                            <div>
                                <p class="text-sm font-black uppercase tracking-widest text-on-surface">Menu Produk</p>
                                <p class="text-[10px] text-outline font-medium">Klik untuk menyembunyikan katalog produk</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="menu_products" value="1" class="sr-only peer" <?php echo @$org['config']['menu_products'] ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-8 shadow-sm">
                <h3 class="text-xl font-black text-on-surface mb-6">Konfigurasi Konten Kustom (Raw JSON)</h3>
                <div class="space-y-3">
                    <label class="block text-xs font-black text-outline uppercase tracking-[0.2em] px-1">Pengaturan Tambahan Aplikasi</label>
                    <textarea name="app_content" rows="6" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all placeholder:text-outline/50" placeholder='{"theme": "dark", "footer_text": "Copyright 2026"}'><?php echo @$org['config']['app_content']; ?></textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-8 py-4 bg-primary text-on-primary font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-dim transition-all text-xs uppercase tracking-widest">
                    Simpan Seluruh Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Product Modal (Add/Edit) -->
<div id="productModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden items-center justify-center p-4">
    <div class="bg-surface-container-lowest w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div class="px-10 py-8 border-b border-outline-variant/10 flex justify-between items-center">
            <h3 id="modalTitle" class="text-2xl font-black text-on-surface tracking-tight">Tambah Produk</h3>
            <button onclick="closeProductModal()" class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="productForm" action="<?php echo base_url('products/store_product'); ?>" method="POST" class="p-10 space-y-6">
            <input type="hidden" name="org_id" value="<?php echo $org['id']; ?>">
            <input type="hidden" name="product_id" id="form_product_id">

            <div class="space-y-3">
                <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Nama Produk</label>
                <input type="text" name="name" id="form_name" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="Contoh: Drone Aether X1" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Kode SKU</label>
                    <div class="flex items-center gap-2 bg-surface-container-low border border-outline-variant/30 rounded-2xl p-1 pr-3 focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                        <input type="text" name="sku" id="form_sku" class="flex-1 bg-transparent border-none px-4 py-3 text-sm focus:ring-0 outline-none" placeholder="SKU-XXXX" required>
                        <button type="button" onclick="generateSKU()" class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center hover:bg-primary/20 transition-all group/gen" title="Generate SKU">
                            <span class="material-symbols-outlined text-xl group-hover/gen:rotate-180 transition-transform duration-500">refresh</span>
                        </button>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Kategori</label>
                    <select name="category" id="form_category" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all appearance-none cursor-pointer">
                        <option value="">Pilih Kategori</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['name']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-xs font-bold text-outline">Rp</span>
                        <input type="number" name="price" id="form_price" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl pl-12 pr-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none" placeholder="0" required>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Status Awal</label>
                    <select name="status" id="form_status" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
                        <option value="Active">Aktif</option>
                        <option value="In Review">Review</option>
                        <option value="Draft">Draft</option>
                    </select>
                </div>
            </div>

            <div class="pt-6 flex gap-4">
                <button type="button" onclick="closeProductModal()" class="flex-1 px-6 py-4 border border-outline-variant/30 text-on-surface font-black rounded-2xl hover:bg-surface-container-high transition-all text-xs uppercase tracking-widest">Batal</button>
                <button type="submit" class="flex-1 px-6 py-4 bg-primary text-on-primary font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-dim transition-all text-xs uppercase tracking-widest">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
    document.getElementById('content-' + tab).classList.remove('hidden');
    
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('text-primary', 'border-primary');
        btn.classList.add('text-outline', 'border-transparent');
    });
    const activeBtn = document.getElementById('tab-' + tab);
    activeBtn.classList.remove('text-outline', 'border-transparent');
    activeBtn.classList.add('text-primary', 'border-primary');
    
    window.location.hash = tab;
}

function switchSubTab(sub) {
    document.querySelectorAll('.subtab-content').forEach(content => content.classList.add('hidden'));
    document.getElementById('subcontent-' + sub).classList.remove('hidden');
    
    document.querySelectorAll('.subtab-btn').forEach(btn => {
        btn.classList.remove('bg-primary/10', 'border-l-4', 'border-primary');
        btn.classList.add('bg-transparent');
    });
    const activeBtn = document.getElementById('subtab-' + sub);
    activeBtn.classList.remove('bg-transparent');
    activeBtn.classList.add('bg-primary/10', 'border-l-4', 'border-primary');
    
    // Store last sub-tab in session/storage if needed
    localStorage.setItem('last_subtab_<?php echo $org['id']; ?>', sub);
}

// Initialize default tab and subtab
document.addEventListener('DOMContentLoaded', () => {
    let initialTab = 'content';
    const hash = window.location.hash.substring(1);
    if (['content', 'api', 'settings'].includes(hash)) {
        initialTab = hash;
    }
    switchTab(initialTab);

    let initialSub = localStorage.getItem('last_subtab_<?php echo $org['id']; ?>') || 'dashboard';
    switchSubTab(initialSub);
});

function generateSKU() {
    const prefix = '<?php echo strtoupper(substr($org['shop_name'], 0, 3)); ?>';
    const random = Math.random().toString(36).substring(2, 7).toUpperCase();
    document.getElementById('form_sku').value = prefix + '-' + random;
}

function openProductModal(isEdit = false) {
    const modal = document.getElementById('productModal');
    const title = document.getElementById('modalTitle');
    const form = document.getElementById('productForm');
    
    if (isEdit) {
        title.textContent = 'Edit Produk';
        form.action = '<?php echo base_url('products/update_product'); ?>';
    } else {
        title.textContent = 'Tambah Produk';
        form.action = '<?php echo base_url('products/store_product'); ?>';
        form.reset();
        document.getElementById('form_product_id').value = '';
        generateSKU();
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeProductModal() {
    document.getElementById('productModal').classList.add('hidden');
    document.getElementById('productModal').classList.remove('flex');
}

function editProduct(id) {
    fetch('<?php echo base_url('products/ajax_details/'); ?>' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('form_product_id').value = data.id;
            document.getElementById('form_name').value = data.name;
            document.getElementById('form_sku').value = data.sku;
            document.getElementById('form_category').value = data.category;
            document.getElementById('form_price').value = data.price;
            document.getElementById('form_status').value = data.status;
            openProductModal(true);
        });
}

// Test Local API Endpoints (Auto-generated)
function testLocalAPI(path) {
    const baseUrl = '<?php echo base_url('api/org/'.$org['id']); ?>';
    const fullUrl = baseUrl + path;

    const placeholder = document.getElementById('consolePlaceholder');
    const loader = document.getElementById('consoleLoading');
    const output = document.getElementById('consoleOutput');
    const statusDisp = document.getElementById('respStatus');
    const timeDisp = document.getElementById('respTime');
    const bodyDisp = document.getElementById('respBody');
    const reqInfo = document.getElementById('consoleRequestInfo');
    const reqUrl = document.getElementById('consoleRequestUrl');

    // Show request info
    reqInfo.classList.remove('hidden');
    reqUrl.textContent = 'GET ' + fullUrl;

    // Reset console
    placeholder.classList.add('hidden');
    output.classList.add('hidden');
    loader.classList.remove('hidden');

    const startTime = performance.now();

    fetch(fullUrl)
    .then(response => {
        const endTime = performance.now();
        const status = response.status;
        
        return response.json().then(data => {
            loader.classList.add('hidden');
            output.classList.remove('hidden');

            statusDisp.textContent = status + (status === 200 ? ' OK' : '');
            statusDisp.className = 'px-2 py-0.5 rounded font-bold ' + 
                (status < 300 ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500');
            
            timeDisp.textContent = Math.round(endTime - startTime);
            bodyDisp.textContent = JSON.stringify(data, null, 4);
        });
    })
    .catch(error => {
        loader.classList.add('hidden');
        output.classList.remove('hidden');
        statusDisp.textContent = 'ERROR';
        statusDisp.className = 'px-2 py-0.5 rounded bg-red-500/10 text-red-500 font-bold';
        bodyDisp.textContent = 'Connection error: ' + error.message;
    });
}


function clearConsole() {
    document.getElementById('consolePlaceholder').classList.remove('hidden');
    document.getElementById('consoleOutput').classList.add('hidden');
    document.getElementById('consoleLoading').classList.add('hidden');
}

window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        closeProductModal();
    }
}
</script>

<style>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}

.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.1);
}
</style>
