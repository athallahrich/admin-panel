<div class="p-8 max-w-6xl mx-auto w-full">
    <!-- Header Section -->
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="font-headline text-3xl font-extrabold tracking-tight text-on-surface"><?php echo lang('prod_title'); ?></h1>
            <p class="font-body text-sm text-on-surface-variant mt-2"><?php echo lang('prod_subtitle'); ?></p>
        </div>
        <div class="flex gap-3">
            <button class="px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container font-medium text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">filter_list</span>
                <?php echo lang('prod_btn_filters'); ?>
            </button>
            <button class="px-4 py-2 rounded-xl bg-surface-container-high text-on-surface-variant font-medium text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                <?php echo lang('prod_btn_export_grid'); ?>
            </button>
        </div>
    </div>
    <!-- Bento Stats Grid (Editorial Highlights) -->
    <div class="grid grid-cols-4 gap-6 mb-10">
        <div class="col-span-1 bg-surface-container-low p-6 rounded-xl">
            <p class="font-label text-xs font-semibold text-outline uppercase tracking-wider mb-2"><?php echo lang('prod_total_managed'); ?></p>
            <p class="font-headline text-4xl font-extrabold text-primary">1,284</p>
            <p class="text-[10px] text-on-surface-variant mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs text-green-600">trending_up</span>
                +12% <?php echo lang('prod_from_last_month'); ?>
            </p>
        </div>
        <div class="col-span-1 bg-surface-container-low p-6 rounded-xl">
            <p class="font-label text-xs font-semibold text-outline uppercase tracking-wider mb-2"><?php echo lang('prod_active_stores'); ?></p>
            <p class="font-headline text-4xl font-extrabold text-primary">42</p>
            <div class="mt-3 flex -space-x-2">
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-300"></div>
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-400"></div>
                <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-500"></div>
            </div>
        </div>
        <div class="col-span-2 bg-primary-container p-6 rounded-xl flex items-center justify-between">
            <div>
                <p class="font-label text-xs font-semibold text-on-primary-container uppercase tracking-wider mb-2"><?php echo lang('prod_system_health'); ?></p>
                <p class="font-headline text-2xl font-bold text-on-primary-container"><?php echo lang('prod_arch_status'); ?></p>
                <p class="text-sm text-on-primary-container/80 mt-1"><?php echo lang('prod_latency_msg'); ?></p>
            </div>
            <span class="material-symbols-outlined text-5xl text-on-primary-container/20">hub</span>
        </div>
    </div>
    <!-- Tree Grid Layout -->
    <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0px_12px_32px_rgba(42,52,57,0.06)]">
        <!-- Table Header -->
        <div class="grid grid-cols-12 bg-surface-container-highest px-8 py-4">
            <div class="col-span-4 font-label text-xs font-bold text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_user'); ?></div>
            <div class="col-span-3 font-label text-xs font-bold text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_shop'); ?></div>
            <div class="col-span-4 font-label text-xs font-bold text-on-surface-variant uppercase tracking-widest"><?php echo lang('prod_th_link'); ?></div>
            <div class="col-span-1"></div>
        </div>
        
        <?php foreach($organizations as $org): ?>
        <!-- Row: <?php echo $org['expanded'] ? 'Expanded' : 'Collapsed'; ?> -->
        <div class="<?php echo $org['expanded'] ? 'bg-surface-container-low/30' : ''; ?>">
            <!-- Parent -->
            <div class="grid grid-cols-12 px-8 py-6 items-center border-b border-surface-container-high <?php echo $org['expanded'] ? 'bg-surface-container-low/50' : 'hover:bg-surface-container-low transition-colors'; ?>">
                <div class="col-span-4 flex items-center gap-4">
                    <button class="w-8 h-8 rounded-full flex items-center justify-center <?php echo $org['expanded'] ? 'bg-primary-container text-primary' : 'hover:bg-surface-container-high transition-all'; ?>">
                        <span class="material-symbols-outlined text-on-surface-variant"><?php echo $org['expanded'] ? 'expand_more' : 'chevron_right'; ?></span>
                    </button>
                    <img class="w-10 h-10 rounded-full object-cover shadow-sm" src="<?php echo $org['avatar']; ?>" alt="<?php echo $org['name']; ?>"/>
                    <div>
                        <p class="font-headline font-bold text-sm text-on-surface"><?php echo $org['name']; ?></p>
                        <p class="font-body text-xs text-on-surface-variant"><?php echo $org['email']; ?></p>
                    </div>
                </div>
                <div class="col-span-3">
                    <span class="font-headline font-bold text-sm text-primary"><?php echo $org['shop_name']; ?></span>
                </div>
                <div class="col-span-4">
                    <code class="text-xs font-body text-on-surface-variant bg-surface-container px-2 py-1 rounded"><?php echo $org['link']; ?></code>
                </div>
                <div class="col-span-1 flex justify-end">
                    <span class="material-symbols-outlined text-outline">more_horiz</span>
                </div>
            </div>
            
            <?php if($org['expanded'] && isset($org['products'])): ?>
            <!-- Nested Table -->
            <div class="px-8 pb-8 pt-4">
                <div class="tree-indent border-l-2 border-primary/20">
                    <div class="bg-surface-container-lowest rounded-xl border border-surface-container-high overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th class="px-6 py-3 font-label text-[10px] font-bold text-outline uppercase tracking-widest"><?php echo lang('prod_th_product'); ?></th>
                                    <th class="px-6 py-3 font-label text-[10px] font-bold text-outline uppercase tracking-widest"><?php echo lang('prod_th_sku'); ?></th>
                                    <th class="px-6 py-3 font-label text-[10px] font-bold text-outline uppercase tracking-widest"><?php echo lang('prod_th_category'); ?></th>
                                    <th class="px-6 py-3 font-label text-[10px] font-bold text-outline uppercase tracking-widest"><?php echo lang('prod_th_price'); ?></th>
                                    <th class="px-6 py-3 font-label text-[10px] font-bold text-outline uppercase tracking-widest"><?php echo lang('prod_th_status'); ?></th>
                                </tr>
                            </thead>
                            <tbody class="font-body text-sm">
                                <?php foreach($org['products'] as $product): ?>
                                <tr class="border-b border-surface-container-high last:border-none">
                                    <td class="px-6 py-4 font-headline font-bold text-on-surface"><?php echo $product['name']; ?></td>
                                    <td class="px-6 py-4 text-on-surface-variant"><?php echo $product['sku']; ?></td>
                                    <td class="px-6 py-4"><?php echo $product['category']; ?></td>
                                    <td class="px-6 py-4 font-bold text-primary">$<?php echo number_format($product['price'], 2); ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 <?php echo $product['status_class']; ?> rounded-full text-[10px] font-bold uppercase"><?php echo $product['status']; ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- Pagination Footer (Subtle) -->
    <div class="mt-8 flex justify-between items-center text-on-surface-variant">
        <p class="text-xs font-medium">Showing <span class="text-on-surface">3</span> organizations out of <span class="text-on-surface">12</span></p>
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 rounded-lg flex items-center justify-center border border-surface-container-high hover:bg-surface-container-low text-outline">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-primary text-on-primary text-xs font-bold">1</button>
            <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface-container-low text-xs font-medium">2</button>
            <button class="w-8 h-8 rounded-lg flex items-center justify-center border border-surface-container-high hover:bg-surface-container-low text-outline">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
    </div>
</div>
