<!-- SideNavBar Component -->
<aside class="fixed left-0 top-0 h-screen w-[280px] bg-[#f0f4f7]/80 dark:bg-slate-800/90 backdrop-blur-xl shadow-[12px_0px_32px_rgba(42,52,57,0.04)] z-50 flex flex-col py-8 px-6 gap-2">
    <div class="mb-10 px-4">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">architecture</span>
            </div>
            <h1 class="font-manrope text-lg font-black text-[#0053db] dark:text-blue-400">Lander Admin</h1>
        </div>
        <p class="font-manrope text-xs font-medium text-on-surface-variant px-1"><?php echo lang('global_digital_curator_mode'); ?></p>
    </div>
    <nav class="flex-1 flex flex-col gap-2">
        <!-- Dashboard -->
        <a class="<?php echo ($active_menu == 'dashboard') ? 'bg-[#dbe1ff] dark:bg-blue-900/40 text-[#0048bf] dark:text-blue-100' : 'text-[#566166] dark:text-slate-400 hover:text-[#0053db] dark:hover:text-blue-300 hover:bg-[#e1e9ee] dark:hover:bg-slate-700/50'; ?> rounded-full px-4 py-3 flex items-center gap-3 font-bold ease-in-out transform transition-all hover:translate-x-1" href="<?php echo site_url('dashboard'); ?>">
            <span class="material-symbols-outlined" style="<?php echo ($active_menu == 'dashboard') ? "font-variation-settings: 'FILL' 1;" : ""; ?>">dashboard</span>
            <span class="font-manrope text-sm font-medium"><?php echo lang('global_nav_dashboard'); ?></span>
        </a>
        <!-- Products -->
        <a class="<?php echo ($active_menu == 'products') ? 'bg-[#dbe1ff] dark:bg-blue-900/40 text-[#0048bf] dark:text-blue-100' : 'text-[#566166] dark:text-slate-400 hover:text-[#0053db] dark:hover:text-blue-300 hover:bg-[#e1e9ee] dark:hover:bg-slate-700/50'; ?> rounded-full px-4 py-3 flex items-center gap-3 font-bold ease-in-out transform transition-all hover:translate-x-1" href="<?php echo site_url('products/grid'); ?>">
            <span class="material-symbols-outlined" style="<?php echo ($active_menu == 'products') ? "font-variation-settings: 'FILL' 1;" : ""; ?>">inventory_2</span>
            <span class="font-manrope text-sm font-medium"><?php echo lang('global_nav_products'); ?></span>
        </a>
        <!-- Subscriptions -->
        <a class="<?php echo ($active_menu == 'subscriptions') ? 'bg-[#dbe1ff] dark:bg-blue-900/40 text-[#0048bf] dark:text-blue-100' : 'text-[#566166] dark:text-slate-400 hover:text-[#0053db] dark:hover:text-blue-300 hover:bg-[#e1e9ee] dark:hover:bg-slate-700/50'; ?> rounded-full px-4 py-3 flex items-center gap-3 font-bold ease-in-out transform transition-all hover:translate-x-1" href="<?php echo site_url('subscriptions'); ?>">
            <span class="material-symbols-outlined" style="<?php echo ($active_menu == 'subscriptions') ? "font-variation-settings: 'FILL' 1;" : ""; ?>">payments</span>
            <span class="font-manrope text-sm font-medium"><?php echo lang('global_nav_subscription'); ?></span>
        </a>
        <!-- Settings -->
        <a class="<?php echo ($active_menu == 'settings') ? 'bg-[#dbe1ff] dark:bg-blue-900/40 text-[#0048bf] dark:text-blue-100' : 'text-[#566166] dark:text-slate-400 hover:text-[#0053db] dark:hover:text-blue-300 hover:bg-[#e1e9ee] dark:hover:bg-slate-700/50'; ?> rounded-full px-4 py-3 flex items-center gap-3 font-bold ease-in-out transform transition-all hover:translate-x-1" href="<?php echo site_url('content/settings'); ?>">
            <span class="material-symbols-outlined" style="<?php echo ($active_menu == 'settings') ? "font-variation-settings: 'FILL' 1;" : ""; ?>">settings</span>
            <span class="font-manrope text-sm font-medium"><?php echo lang('global_nav_settings'); ?></span>
        </a>
    </nav>
    <div class="mt-auto px-4 py-4 rounded-2xl bg-surface-container-lowest shadow-sm">
        <div class="flex items-center gap-3">
            <img class="w-10 h-10 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1ytlbL4sGPgvxL2yKoxEJJRfywcsZM3o9J9Ohoc-yvY51oFacq-JG2_wAB9sfRc581XED7ocbYsQoHUCJopmW7HhY25FxzJWua4brxVl-87K-_jumJDNvLnzCtC2AVlYcrUvEJyXxeEaI3R5nT2VraUU78hLE7KoYAIDn1SN_NYuwf6lqi8UUFp7C6bnrrM_QfpP6hsR_T9-EfEPoa_7Jbtale30gz0kHZwLUF_sAgGKUTX4CMDDuy57kNQQIh8IUsW19Mn6rBe-O" alt="Alex Rivera"/>
            <div>
                <p class="text-sm font-bold text-on-surface">Alex Rivera</p>
                <p class="text-xs text-on-surface-variant"><?php echo lang('global_system_admin'); ?></p>
            </div>
        </div>
    </div>
</aside>
<main class="flex-1 ml-[280px] flex flex-col min-h-screen">
