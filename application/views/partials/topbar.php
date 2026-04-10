<!-- TopNavBar Component -->
<header class="flex justify-between items-center w-full px-8 h-16 sticky top-0 z-40 no-border bg-[#f7f9fb] dark:bg-slate-900 shadow-none">
    <div class="flex items-center gap-6">
        <h2 class="font-manrope text-xl font-extrabold text-[#0053db] dark:text-blue-500">The Executive</h2>
        <div class="relative hidden lg:block">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
            <input class="bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-1.5 pl-10 pr-4 text-sm font-body outline-none w-64" placeholder="<?php echo lang('global_quick_search'); ?>" type="text"/>
        </div>
    </div>
    <div class="flex items-center gap-4">
        <button class="p-2 text-[#566166] hover:bg-[#f0f4f7] dark:hover:bg-slate-800 transition-colors rounded-full scale-95 active:transition-transform relative">
            <span class="material-symbols-outlined">notifications</span>
            <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
        </button>
        <button class="p-2 text-[#566166] hover:bg-[#f0f4f7] dark:hover:bg-slate-800 transition-colors rounded-full scale-95 active:transition-transform">
            <span class="material-symbols-outlined">help_outline</span>
        </button>
        
        <!-- Language Switcher -->
        <div class="flex items-center bg-surface-container-low rounded-full p-1 mx-2">
            <a href="<?php echo site_url('language/switch_lang/english'); ?>" class="text-[10px] font-bold px-3 py-1.5 rounded-full transition-colors <?php echo ($this->session->userdata('site_lang') == 'english' || !$this->session->userdata('site_lang')) ? 'bg-primary text-white' : 'text-on-surface-variant hover:text-primary'; ?>">EN</a>
            <a href="<?php echo site_url('language/switch_lang/indonesian'); ?>" class="text-[10px] font-bold px-3 py-1.5 rounded-full transition-colors <?php echo ($this->session->userdata('site_lang') == 'indonesian') ? 'bg-primary text-white' : 'text-on-surface-variant hover:text-primary'; ?>">ID</a>
        </div>

        <div class="h-8 w-px bg-surface-container-high mx-1"></div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="font-manrope text-sm font-semibold tracking-tight text-[#2a3439] dark:text-slate-100"><?php echo lang('global_administrator'); ?></p>
                <p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest"><?php echo lang('global_superuser'); ?></p>
            </div>
            <img alt="Administrator Profile" class="w-10 h-10 rounded-full object-cover ring-2 ring-primary-container" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAF-5zlTo-npUNnfzCUqR7phUoHvmH2YL9DPxYggsfFXImtZZWJMmNf_aJnDHIWmOoeSxL6kit6RZrjnB-SlA8oAoe-YsaiyONsEW2yYdKJkilpBFEpaw2UXvUs6ofJdt5ZottLgJ1qGaMAM1PCB63g1mppxqvoCd8IGTi9f89bgse62PoMkF_1BrTZLBn7Y6FO4Wz_JOa63YsUY1WrSnZtapCHr2ipeKyZ62XpJNA-InaMqBxu5Kd5hKk6qy49v94WrSh_OKB3DSSZ"/>
        </div>
    </div>
</header>
