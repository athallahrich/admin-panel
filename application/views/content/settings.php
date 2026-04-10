<!-- Main Content Area -->
<form action="<?php echo base_url('content/save_settings'); ?>" method="POST">
<div class="flex-1 p-8 lg:p-12 max-w-7xl w-full mx-auto">
    <?php if($this->session->flashdata('success')): ?>
    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
        <span class="material-symbols-outlined">check_circle</span>
        <p class="text-sm font-bold"><?php echo $this->session->flashdata('success'); ?></p>
    </div>
    <?php endif; ?>
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-2">
                <span class="hover:text-primary transition-colors cursor-pointer"><?php echo lang('set_breadcrumb'); ?></span>
            </nav>
            <h1 class="font-manrope text-4xl font-extrabold tracking-tight text-on-surface"><?php echo lang('set_title'); ?></h1>
            <p class="font-body text-on-surface-variant mt-2 text-lg"><?php echo lang('set_subtitle'); ?></p>
        </div>
        <div class="flex items-center gap-4 w-full md:w-auto">
            <button class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-secondary-container text-on-secondary-container rounded-xl font-manrope font-bold hover:bg-secondary-fixed-dim transition-all shadow-sm">
                <span class="material-symbols-outlined">visibility</span>
                <?php echo lang('set_btn_preview'); ?>
            </button>
            <button type="submit" class="flex-1 md:flex-none px-8 py-3 bg-primary text-on-primary rounded-xl font-manrope font-bold hover:bg-primary-dim transition-all shadow-lg shadow-primary/20">
                <?php echo lang('set_btn_save'); ?>
            </button>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Hero Section Editor (7 cols) -->
        <section class="lg:col-span-7 flex flex-col gap-8">
            <div class="bg-surface-container-low rounded-[2rem] p-8 lg:p-10 shadow-sm border border-outline-variant/10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-primary-container rounded-full flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shutter_speed</span>
                    </div>
                    <div>
                        <h3 class="font-manrope text-xl font-bold"><?php echo lang('set_section_hero'); ?></h3>
                        <p class="text-sm text-on-surface-variant"><?php echo lang('set_section_hero_desc'); ?></p>
                    </div>
                </div>
                <div class="space-y-8">
                    <!-- Hero Title -->
                    <div class="group">
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php echo lang('set_hero_title'); ?></label>
                        <input name="hero_title" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 text-xl font-manrope font-extrabold text-on-surface outline-none placeholder:text-outline-variant" type="text" value="<?php echo $hero['title']; ?>"/>
                        <p class="text-xs text-outline mt-2 italic"><?php echo lang('set_hero_title_hint'); ?></p>
                    </div>
                    <!-- Hero Subtitle -->
                    <div class="group">
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php echo lang('set_hero_subcaption'); ?></label>
                        <textarea name="hero_subtitle" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 font-body text-on-surface-variant outline-none resize-none" rows="3"><?php echo $hero['subtitle']; ?></textarea>
                    </div>
                    <!-- CTA Config -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php echo lang('set_primary_cta'); ?></label>
                            <div class="relative">
                                <input name="cta_label" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 pl-2 pr-10 font-manrope font-bold text-on-surface outline-none" type="text" value="<?php echo $hero['cta_label']; ?>"/>
                                <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline">smart_button</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php echo lang('set_dest_link'); ?></label>
                            <input name="cta_link" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 text-sm font-body text-primary outline-none" type="text" value="<?php echo $hero['cta_link']; ?>"/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Contact Information (Nested below hero) -->
            <div class="bg-surface-container-low rounded-[2rem] p-8 lg:p-10 shadow-sm border border-outline-variant/10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-tertiary-container rounded-full flex items-center justify-center text-tertiary">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">contact_support</span>
                    </div>
                    <div>
                        <h3 class="font-manrope text-xl font-bold">Contact Points</h3>
                        <p class="text-sm text-on-surface-variant">Global support and outreach coordinates.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-8">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest">Business Email</label>
                        <input name="email" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 font-body text-on-surface outline-none" type="email" value="<?php echo $hero['email']; ?>"/>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest">Support Line</label>
                        <input name="phone" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 font-body text-on-surface outline-none" type="text" value="<?php echo $hero['phone']; ?>"/>
                    </div>
                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest">Physical HQ Address</label>
                        <input name="address" class="w-full bg-transparent border-b-2 border-surface-container-high focus:border-primary transition-all duration-300 py-3 font-body text-on-surface outline-none" type="text" value="<?php echo $hero['address']; ?>"/>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sidebar Context/Preview (5 cols) -->
        <aside class="lg:col-span-5 flex flex-col gap-8">
            <!-- Visual Asset Control -->
            <div class="bg-surface-container-lowest rounded-[2rem] p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.06)] overflow-hidden">
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-6"><?php echo lang('set_hero_visual'); ?></label>
                <div class="relative group rounded-2xl overflow-hidden aspect-video bg-surface-container-high">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo $hero['hero_image']; ?>" alt="Hero Preview"/>
                    <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <button class="bg-white/90 backdrop-blur text-primary font-manrope font-bold py-2 px-5 rounded-full mb-2">Replace Image</button>
                        <p class="text-white text-[10px] uppercase font-bold">Max 5MB • 1920x1080</p>
                    </div>
                </div>
                <div class="mt-6 p-4 rounded-xl bg-primary-container/30 border border-primary-container flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">info</span>
                    <p class="text-xs font-medium text-on-primary-container leading-relaxed"><?php echo lang('set_hero_visual_hint'); ?></p>
                </div>
            </div>
            <!-- Content Health Widget -->
            <div class="bg-surface-container-high rounded-[2rem] p-8">
                <h4 class="font-manrope text-sm font-black uppercase tracking-tighter text-on-surface-variant mb-6">Content Readiness Score</h4>
                <div class="flex items-end gap-2 mb-2">
                    <span class="font-manrope text-5xl font-extrabold text-primary"><?php echo $hero['readiness_score']; ?></span>
                    <span class="text-outline-variant font-bold mb-1">/100</span>
                </div>
                <div class="w-full h-2 bg-surface rounded-full overflow-hidden mb-6">
                    <div class="h-full bg-primary rounded-full" style="width: <?php echo $hero['readiness_score']; ?>%;"></div>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3 text-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary text-base" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        Headline impact verified
                    </li>
                    <li class="flex items-center gap-3 text-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary text-base" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        Contact info localized
                    </li>
                    <li class="flex items-center gap-3 text-sm text-outline-variant">
                        <span class="material-symbols-outlined text-base">radio_button_unchecked</span>
                        SEO Meta-description missing
                    </li>
                </ul>
            </div>
            <!-- Meta Tags (Quick Toggle) -->
            <div class="bg-surface-container-low rounded-[2rem] p-8 border border-outline-variant/10">
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-6">SEO & Social Discovery</label>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-surface-container-highest">
                        <div>
                            <p class="font-manrope text-sm font-bold">Search Indexing</p>
                            <p class="text-[10px] text-on-surface-variant uppercase font-medium">Visible to Google</p>
                        </div>
                        <div class="w-10 h-5 <?php echo $hero['search_indexing'] ? 'bg-primary' : 'bg-surface-dim'; ?> rounded-full relative cursor-pointer">
                            <div class="w-3 h-3 bg-white rounded-full absolute top-1 <?php echo $hero['search_indexing'] ? 'right-1' : 'left-1'; ?>"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-surface-container-highest">
                        <div>
                            <p class="font-manrope text-sm font-bold">Social Cards</p>
                            <p class="text-[10px] text-on-surface-variant uppercase font-medium">Auto-generate Preview</p>
                        </div>
                        <div class="w-10 h-5 <?php echo $hero['social_cards'] ? 'bg-primary' : 'bg-surface-dim'; ?> rounded-full relative cursor-pointer">
                            <div class="w-3 h-3 bg-white rounded-full absolute top-1 <?php echo $hero['social_cards'] ? 'right-1' : 'left-1'; ?>"></div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
</form>
