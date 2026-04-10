<div class="p-8 max-w-6xl mx-auto w-full group/page">
    <?php if($this->session->flashdata('success')): ?>
    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
        <span class="material-symbols-outlined">check_circle</span>
        <p class="text-sm font-bold"><?php echo $this->session->flashdata('success'); ?></p>
    </div>
    <?php endif; ?>

    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
            <h1 class="font-headline text-3xl font-extrabold tracking-tight text-on-surface">Arsitektur Pohon Produk</h1>
            <p class="font-body text-sm text-on-surface-variant mt-2">Kelola inventaris pedagang hierarkis dan distribusi toko.</p>
        </div>
        <div class="flex flex-wrap gap-3 w-full md:w-auto">
            <form action="<?php echo base_url('products/grid'); ?>" method="GET" class="relative flex-1 md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
                <input name="q" value="<?php echo $this->input->get('q'); ?>" class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/30 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Search..."/>
            </form>
            <button onclick="openOrgModal()" class="px-4 py-2 rounded-xl bg-primary text-on-primary font-bold text-sm flex items-center gap-2 shadow-lg shadow-primary/20 hover:bg-primary-dim transition-all">
                <span class="material-symbols-outlined text-sm">add_business</span>
                New Organization
            </button>
            <button class="px-4 py-2 rounded-xl bg-surface-container-high text-on-surface-variant font-medium text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                <?php echo lang('prod_btn_export_grid'); ?>
            </button>
        </div>
    </div>

    <!-- Bento Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="col-span-1 bg-surface-container-low p-6 rounded-xl border border-outline-variant/10">
            <p class="font-label text-xs font-semibold text-outline uppercase tracking-wider mb-2">Total Managed</p>
            <p class="font-headline text-4xl font-extrabold text-primary"><?php echo count($organizations); ?></p>
            <p class="text-[10px] text-on-surface-variant mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs text-green-600">trending_up</span>
                +12% vs last month
            </p>
        </div>
        <div class="col-span-1 bg-surface-container-low p-6 rounded-xl border border-outline-variant/10">
            <p class="font-label text-xs font-semibold text-outline uppercase tracking-wider mb-2">Active Stores</p>
            <p class="font-headline text-4xl font-extrabold text-primary">42</p>
            <div class="mt-3 flex -space-x-2">
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-300"></div>
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-400"></div>
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-500"></div>
            </div>
        </div>
        <div class="col-span-2 bg-primary-container p-6 rounded-xl flex items-center justify-between border border-primary-container/20 overflow-hidden relative">
            <div class="relative z-10">
                <p class="font-label text-xs font-semibold text-on-primary-container uppercase tracking-wider mb-2">System Health</p>
                <p class="font-headline text-2xl font-bold text-on-primary-container">Architecture Status: Optimal</p>
                <p class="text-xs text-on-primary-container/70 mt-1">Global latency is within 40ms benchmark.</p>
            </div>
            <span class="material-symbols-outlined text-6xl text-on-primary-container/10 absolute -right-2 top-0">hub</span>
        </div>
    </div>

    <!-- Tree Grid Layout -->
    <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0px_12px_32px_rgba(42,52,57,0.06)] border border-outline-variant/10">
        <!-- Table Header -->
        <div class="grid grid-cols-12 bg-surface-container-highest px-8 py-4">
            <div class="col-span-4 font-label text-[10px] font-black text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_user'); ?></div>
            <div class="col-span-3 font-label text-[10px] font-black text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_shop'); ?></div>
            <div class="col-span-4 font-label text-[10px] font-black text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_link'); ?></div>
            <div class="col-span-1"></div>
        </div>
        
        <?php foreach($organizations as $org): ?>
        <div class="org-row group" id="org-<?php echo $org['id']; ?>">
            <!-- Parent -->
            <div class="grid grid-cols-12 px-8 py-5 items-center border-b border-surface-container-high transition-all">
                <div class="col-span-4 flex items-center gap-4">
                    <button onclick="toggleOrg(<?php echo $org['id']; ?>)" class="expand-btn w-6 h-6 rounded-lg flex items-center justify-center hover:bg-surface-container-high transition-all">
                        <span class="material-symbols-outlined text-outline text-lg" id="chevron-<?php echo $org['id']; ?>">chevron_right</span>
                    </button>
                    <div class="flex items-center gap-3">
                        <img class="w-10 h-10 rounded-full object-cover shadow-sm bg-surface-container" src="<?php echo $org['avatar']; ?>" alt="<?php echo $org['name']; ?>"/>
                        <div>
                            <p class="font-headline font-bold text-sm text-on-surface"><?php echo $org['name']; ?></p>
                            <p class="font-body text-[10px] text-on-surface-variant"><?php echo $org['email']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-span-3">
                    <span class="font-headline font-bold text-sm text-primary"><?php echo $org['shop_name']; ?></span>
                </div>
                <div class="col-span-4">
                    <code class="text-[10px] font-body text-on-surface-variant bg-surface-container-low px-2 py-1 rounded border border-outline-variant/10"><?php echo $org['link']; ?></code>
                </div>
                <div class="col-span-1 flex justify-end relative">
                    <button onclick="toggleMenu(event, <?php echo $org['id']; ?>)" class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-surface-container-high transition-all text-outline">
                        <span class="material-symbols-outlined">more_horiz</span>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div id="menu-<?php echo $org['id']; ?>" class="dropdown-menu hidden absolute right-0 top-10 w-48 bg-surface-container-lowest border border-outline-variant/20 rounded-2xl shadow-2xl z-[50] py-2 animate-in fade-in zoom-in-95 duration-200">
                        <a href="<?php echo base_url('products/details/'.$org['id']); ?>" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-on-surface hover:bg-primary-container hover:text-primary transition-all">
                            <span class="material-symbols-outlined text-lg">info</span>
                            Detail Product
                        </a>
                        <button onclick="toggleStatus(<?php echo $org['id']; ?>)" class="w-full flex items-center gap-3 px-4 py-2 text-sm font-bold text-on-surface hover:bg-error-container hover:text-error transition-all">
                            <span class="material-symbols-outlined text-lg"><?php echo (isset($org['is_active']) && $org['is_active']) ? 'block' : 'check_circle'; ?></span>
                            <?php echo (isset($org['is_active']) && $org['is_active']) ? 'Non-Aktifkan' : 'Aktifkan'; ?>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Nested Summary (Product Preview) -->
            <div class="product-preview px-8 py-4 bg-surface-container-lowest hidden" id="products-<?php echo $org['id']; ?>">
                <div class="border-l-2 border-primary/20 pl-6 py-2">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-xs font-black text-on-surface-variant uppercase">Inventory Summary</h4>
                        <a href="<?php echo base_url('products/details/'.$org['id']); ?>#inventory" class="text-[10px] font-bold text-primary hover:underline">Manage All Inventory</a>
                    </div>
                    <?php if(isset($org['products']) && !empty($org['products'])): ?>
                    <div class="grid grid-cols-3 gap-4">
                        <?php foreach(array_slice($org['products'], 0, 3) as $product): ?>
                        <div class="p-3 bg-surface-container-low rounded-xl border border-outline-variant/5 flex items-center gap-3">
                            <div class="w-10 h-10 bg-surface-container-high rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-outline">package_2</span>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-on-surface truncate w-32"><?php echo $product['name']; ?></p>
                                <p class="text-[9px] text-primary font-bold">$<?php echo number_format($product['price'], 2); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if(count($org['products']) > 3): ?>
                        <div class="p-3 bg-surface-container-low/50 rounded-xl border border-dashed border-outline-variant/20 flex items-center justify-center">
                            <span class="text-[10px] font-bold text-outline">+<?php echo count($org['products']) - 3; ?> more</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-[11px] text-outline italic">No products registered.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Add Organization Modal -->
<div id="orgModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden items-center justify-center p-4">
    <div class="bg-surface-container-lowest w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200 border border-outline-variant/10">
        <div class="px-10 py-8 border-b border-outline-variant/10 flex justify-between items-center">
            <h3 class="text-2xl font-black text-on-surface tracking-tight">New Organization</h3>
            <button onclick="closeOrgModal()" class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="orgForm" action="<?php echo base_url('products/store_organization'); ?>" method="POST" class="p-10 space-y-8">
            <div class="grid grid-cols-1 gap-6">
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Owner Name</label>
                    <input type="text" name="name" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-outline/50" placeholder="e.g. John Curator" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Shop Name</label>
                        <input type="text" name="shop_name" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="Store X" required>
                    </div>
                    <div class="space-y-3">
                        <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Sub-Link</label>
                        <input type="text" name="link" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="sonic-labs">
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Email Coordinates</label>
                    <input type="email" name="email" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="owner@domain.io" required>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-black text-on-surface-variant uppercase tracking-[0.2em] px-1">Avatar URI</label>
                    <input type="text" name="avatar" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="https://...">
                </div>
            </div>

            <div class="pt-6 flex gap-4">
                <button type="button" onclick="closeOrgModal()" class="flex-1 px-6 py-4 border border-outline-variant/30 text-on-surface font-black rounded-2xl hover:bg-surface-container-high transition-all text-xs uppercase tracking-widest">Cancel</button>
                <button type="submit" class="flex-1 px-6 py-4 bg-primary text-on-primary font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-dim transition-all text-xs uppercase tracking-widest">Deploy Org</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleOrg(id) {
    const list = document.getElementById('products-' + id);
    const chevron = document.getElementById('chevron-' + id);
    const isHidden = list.classList.contains('hidden');
    
    if (isHidden) {
        list.classList.remove('hidden');
        chevron.textContent = 'expand_more';
        chevron.parentElement.classList.add('bg-primary-container', 'text-primary');
    } else {
        list.classList.add('hidden');
        chevron.textContent = 'chevron_right';
        chevron.parentElement.classList.remove('bg-primary-container', 'text-primary');
    }
}

function toggleMenu(event, id) {
    event.stopPropagation();
    // Close other menus
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        if (menu.id !== 'menu-' + id) menu.classList.add('hidden');
    });
    
    const menu = document.getElementById('menu-' + id);
    menu.classList.toggle('hidden');
}

function openOrgModal() {
    document.getElementById('orgModal').classList.remove('hidden');
    document.getElementById('orgModal').classList.add('flex');
}

function closeOrgModal() {
    document.getElementById('orgModal').classList.add('hidden');
    document.getElementById('orgModal').classList.remove('flex');
}

function toggleStatus(id) {
    if(confirm('Ubah status organisasi ini?')) {
        window.location.href = '<?php echo base_url('products/toggle_status/'); ?>' + id;
    }
}

// Close menus/modals on outside click
window.onclick = function(event) {
    if (!event.target.closest('.relative')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.add('hidden'));
    }
    const modal = document.getElementById('orgModal');
    if (event.target == modal) {
        closeOrgModal();
    }
}
</script>
