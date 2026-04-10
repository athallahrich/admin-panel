<div class="p-12 max-w-7xl mx-auto w-full">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-4xl font-extrabold text-on-surface tracking-tight mb-2"><?php echo lang('subs_title'); ?></h1>
            <p class="text-on-surface-variant font-body"><?php echo lang('subs_subtitle'); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <button class="bg-surface-container-high text-on-surface font-bold px-4 py-2.5 rounded-full hover:bg-surface-dim transition-all text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">file_download</span>
                <?php echo lang('btn_export_csv'); ?>
            </button>
            <button class="bg-primary text-on-primary font-bold px-6 py-2.5 rounded-full hover:bg-primary-dim transition-all shadow-md text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <?php echo lang('btn_new_subscription'); ?>
            </button>
        </div>
    </div>
    <!-- Data Grid Controls -->
    <div class="bg-surface-container-low rounded-t-3xl p-6 border-b border-outline-variant/20 flex flex-col md:flex-row gap-4 items-center">
        <div class="relative w-full md:w-96">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-lg">search</span>
            <input class="w-full pl-12 pr-4 py-2.5 bg-surface-container-lowest rounded-full border-none focus:ring-2 focus:ring-primary/20 text-sm placeholder:text-outline-variant" placeholder="<?php echo lang('search_placeholder_user_server'); ?>" type="text"/>
        </div>
        <div class="flex items-center gap-2 w-full md:w-auto ml-auto">
            <div class="relative group">
                <button class="px-4 py-2.5 bg-surface-container-lowest rounded-full text-xs font-bold text-on-surface-variant flex items-center gap-2 hover:bg-white transition-all">
                    <?php echo lang('filter_server_all'); ?>
                    <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
            </div>
            <div class="relative group">
                <button class="px-4 py-2.5 bg-surface-container-lowest rounded-full text-xs font-bold text-on-surface-variant flex items-center gap-2 hover:bg-white transition-all">
                    <?php echo lang('filter_duration_all'); ?>
                    <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
            </div>
            <button class="p-2.5 bg-surface-container-lowest rounded-full text-on-surface-variant hover:text-primary hover:bg-white transition-all">
                <span class="material-symbols-outlined text-[20px]">filter_list</span>
            </button>
        </div>
    </div>
    <!-- Modern Data Grid -->
    <div class="bg-surface-container-lowest rounded-b-3xl shadow-[0px_12px_32px_rgba(42,52,57,0.04)] overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-surface-container-low/30 border-b border-outline-variant/10">
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant"><?php echo lang('table_user_identity'); ?></th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant"><?php echo lang('table_license_period'); ?></th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant"><?php echo lang('table_server_infrastructure'); ?></th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant"><?php echo lang('table_endpoint_url'); ?></th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant text-right"><?php echo lang('table_actions'); ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/5">
                    <?php foreach($subscriptions as $sub): ?>
                    <tr class="hover:bg-surface-container-low/20 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary font-bold overflow-hidden">
                                    <?php if(filter_var($sub['avatar'], FILTER_VALIDATE_URL)): ?>
                                        <img class="w-full h-full object-cover" src="<?php echo $sub['avatar']; ?>" alt="User"/>
                                    <?php else: ?>
                                        <span class="text-sm"><?php echo $sub['avatar']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-on-surface"><?php echo $sub['name']; ?></p>
                                    <p class="text-[10px] text-outline font-medium"><?php echo $sub['email']; ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[11px] font-bold rounded-full"><?php echo $sub['period']; ?></span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center <?php echo $sub['bg_infrastructure']; ?> rounded p-1">
                                    <?php if($sub['svg_infrastructure']): ?>
                                        <?php echo $sub['svg_infrastructure']; ?>
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-white text-[14px]"><?php echo $sub['icon_infrastructure']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-sm font-semibold text-on-surface"><?php echo $sub['infrastructure']; ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <a class="text-primary text-sm font-medium hover:underline flex items-center gap-1" href="https://<?php echo $sub['endpoint']; ?>" target="_blank">
                                <?php echo $sub['endpoint']; ?>
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            </a>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <button class="p-2 text-outline-variant hover:text-primary transition-colors opacity-0 group-hover:opacity-100">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="px-8 py-5 bg-surface-container-low/10 flex items-center justify-between border-t border-outline-variant/10">
            <p class="text-xs font-medium text-on-surface-variant"><?php echo lang('text_showing'); ?> <span class="font-bold">1-3</span> <?php echo lang('text_of'); ?> <span class="font-bold">42</span> <?php echo lang('text_subscriptions'); ?></p>
            <div class="flex items-center gap-2">
                <button class="w-8 h-8 rounded-full border border-outline-variant/20 flex items-center justify-center hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined text-lg">chevron_left</span>
                </button>
                <button class="w-8 h-8 rounded-full bg-primary text-on-primary text-[11px] font-bold">1</button>
                <button class="w-8 h-8 rounded-full text-[11px] font-bold hover:bg-surface-container-high">2</button>
                <button class="w-8 h-8 rounded-full text-[11px] font-bold hover:bg-surface-container-high">3</button>
                <button class="w-8 h-8 rounded-full border border-outline-variant/20 flex items-center justify-center hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined text-lg">chevron_right</span>
                </button>
            </div>
        </div>
    </div>
    <!-- Footer Policy Link -->
    <div class="mt-12 text-center">
        <p class="text-on-surface-variant text-xs font-medium">
            <?php echo lang('footer_need_custom'); ?> <a class="text-primary font-bold hover:underline" href="#"><?php echo lang('footer_contact_architects'); ?></a>
        </p>
    </div>
</div>
