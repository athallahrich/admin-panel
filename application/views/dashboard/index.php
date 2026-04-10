<!-- Dashboard Canvas -->
<div class="p-8 max-w-7xl mx-auto w-full">
    <!-- Hero Header Section -->
    <div class="mb-10">
        <h2 class="text-3xl font-black text-on-surface mb-2"><?php echo lang('dashboard_management_overview'); ?></h2>
        <p class="text-on-surface-variant font-body"><?php echo lang('dashboard_welcome_message'); ?></p>
    </div>
    <!-- Bento Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Metric 1: Products -->
        <div class="relative overflow-hidden p-8 rounded-full bg-surface-container-lowest shadow-[0px_12px_32px_rgba(42,52,57,0.04)] group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-container/20 rounded-full blur-2xl group-hover:bg-primary-container/40 transition-all"></div>
            <p class="label-md font-body text-outline mb-1"><?php echo lang('dashboard_total_products'); ?></p>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black font-manrope text-primary"><?php echo $stats['total_products']; ?></span>
                <span class="text-xs font-bold text-success text-[#008a5d] bg-[#e6f4ea] px-2 py-0.5 rounded-full"><?php echo $stats['products_growth']; ?></span>
            </div>
            <div class="mt-4 flex items-center gap-2 text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">inventory</span>
                <span class="text-xs"><?php echo lang('dashboard_live_in_directory'); ?></span>
            </div>
        </div>
        <!-- Metric 2: Subscription -->
        <div class="relative overflow-hidden p-8 rounded-full bg-surface-container-lowest shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
            <p class="label-md font-body text-outline mb-1"><?php echo lang('dashboard_subscription_status'); ?></p>
            <div class="flex flex-col gap-1">
                <span class="text-xl font-bold font-manrope text-on-surface"><?php echo $stats['subscription_status']; ?></span>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-primary"><?php echo $stats['days_remaining']; ?> <?php echo lang('dashboard_days_remaining'); ?></span>
                    <div class="flex-1 h-1.5 bg-surface-container rounded-full overflow-hidden max-w-[100px]">
                        <div class="w-[75%] h-full bg-primary"></div>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">event_repeat</span>
                <span class="text-xs"><?php echo lang('dashboard_next_billing'); ?> <?php echo $stats['billing_date']; ?></span>
            </div>
        </div>
        <!-- Metric 3: Visitors -->
        <div class="relative overflow-hidden p-8 rounded-full bg-primary text-on-primary shadow-[0px_12px_32px_rgba(0,83,219,0.15)]">
            <p class="label-md font-body text-primary-container opacity-80 mb-1"><?php echo lang('dashboard_monthly_visitors'); ?></p>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black font-manrope"><?php echo $stats['monthly_visitors']; ?></span>
            </div>
            <div class="mt-4 flex items-center gap-2 text-primary-container">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                <span class="text-xs font-medium"><?php echo $stats['visitors_growth']; ?> <?php echo lang('dashboard_above_previous_month'); ?></span>
            </div>
            <div class="absolute right-6 bottom-6 opacity-20">
                <span class="material-symbols-outlined text-6xl">groups</span>
            </div>
        </div>
    </div>
    <!-- Main Content Area: Activity and Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activity Table (Left - 2/3) -->
        <div class="lg:col-span-2 bg-surface-container-low rounded-3xl p-1 overflow-hidden">
            <div class="p-8 flex justify-between items-center">
                <h3 class="text-xl font-extrabold font-manrope text-on-surface"><?php echo lang('dashboard_recent_content_updates'); ?></h3>
                <button class="text-sm font-bold text-primary hover:underline transition-all"><?php echo lang('dashboard_view_full_log'); ?></button>
            </div>
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-surface-container-highest">
                            <th class="px-8 py-4 font-manrope text-xs font-black uppercase tracking-wider text-on-surface-variant"><?php echo lang('dashboard_product_name'); ?></th>
                            <th class="px-8 py-4 font-manrope text-xs font-black uppercase tracking-wider text-on-surface-variant"><?php echo lang('dashboard_change_type'); ?></th>
                            <th class="px-8 py-4 font-manrope text-xs font-black uppercase tracking-wider text-on-surface-variant"><?php echo lang('dashboard_author'); ?></th>
                            <th class="px-8 py-4 font-manrope text-xs font-black uppercase tracking-wider text-on-surface-variant text-right"><?php echo lang('dashboard_timestamp'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="bg-surface-container-lowest">
                        <?php foreach($updates as $update): ?>
                        <tr class="group hover:bg-surface-container-low transition-colors">
                            <td class="px-8 py-5 border-b border-surface-container-high group-last:border-none">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: <?php echo $update['bg']; ?>; color: <?php echo $update['color']; ?>;">
                                        <span class="material-symbols-outlined text-lg"><?php echo $update['icon']; ?></span>
                                    </div>
                                    <span class="font-body text-sm font-semibold text-on-surface"><?php echo $update['product']; ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-5 border-b border-surface-container-high group-last:border-none">
                                <span class="px-3 py-1 <?php echo $update['label_class']; ?> text-[10px] font-bold rounded-full"><?php echo $update['type']; ?></span>
                            </td>
                            <td class="px-8 py-5 border-b border-surface-container-high group-last:border-none text-sm text-on-surface-variant font-body"><?php echo $update['author']; ?></td>
                            <td class="px-8 py-5 border-b border-surface-container-high group-last:border-none text-right text-xs text-outline font-body"><?php echo $update['timestamp']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Sidebar Content: Quick Actions & Status (Right - 1/3) -->
        <div class="flex flex-col gap-6">
            <!-- Quick Actions -->
            <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
                <h3 class="text-lg font-extrabold font-manrope mb-6"><?php echo lang('dashboard_quick_tools'); ?></h3>
                <div class="grid grid-cols-2 gap-4">
                    <button class="flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-container-low hover:bg-primary-container transition-all group border-none">
                        <span class="material-symbols-outlined text-primary mb-2">add_box</span>
                        <span class="text-xs font-bold text-on-surface group-hover:text-primary"><?php echo lang('dashboard_new_page'); ?></span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-container-low group border-none relative opacity-60 cursor-not-allowed">
                        <div class="absolute top-2 right-2 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                            <span class="text-[8px] font-black text-amber-600 uppercase tracking-tighter">In Dev</span>
                        </div>
                        <span class="material-symbols-outlined text-outline-variant mb-2">auto_awesome</span>
                        <span class="text-xs font-bold text-outline-variant"><?php echo lang('dashboard_ai_rewrite'); ?></span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-container-low hover:bg-primary-container transition-all group border-none">
                        <span class="material-symbols-outlined text-primary mb-2">publish</span>
                        <span class="text-xs font-bold text-on-surface group-hover:text-primary"><?php echo lang('dashboard_deploy_all'); ?></span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-container-low hover:bg-primary-container transition-all group border-none">
                        <span class="material-symbols-outlined text-primary mb-2">analytics</span>
                        <span class="text-xs font-bold text-on-surface group-hover:text-primary"><?php echo lang('dashboard_reports'); ?></span>
                    </button>
                </div>
            </div>
            <!-- Visual Status Card -->
            <div class="relative h-64 rounded-3xl overflow-hidden shadow-lg group">
                <img class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoAD4MJvmaPyrOc8iwSzGEeIlm6OVqXtRBkwiAUBWU_laRuoJVnNnnYkEmB6_LCbdtI_rKYIVuMxZrNReugtpaalJqVXLLM-WvRJ4qs5oBMkGShdAqRfdwTwz4cUp9So7tShVwSV2eRllYEbx2rL3EfHUIC0glpTjAi6P7wSz7yjzbbMcHJSm5uShkPK7jYzebiFb7eEBdQ4hYWlfa3fguP-1a3Q1de3qWd7tFq39LUuV5LpM4swZPxFOuztyDnz5GDs4mW_j-H0lu" alt="Status Visualization"/>
                <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent flex flex-col justify-end p-6">
                    <h4 class="text-on-primary font-manrope font-bold text-lg mb-1"><?php echo lang('dashboard_architecture_health'); ?></h4>
                    <p class="text-primary-container text-xs font-medium mb-4"><?php echo lang('dashboard_uptime_message'); ?></p>
                    <div class="flex gap-1">
                        <div class="w-1.5 h-6 bg-primary-container/40 rounded-full animate-pulse"></div>
                        <div class="w-1.5 h-8 bg-primary-container/60 rounded-full"></div>
                        <div class="w-1.5 h-5 bg-primary-container/30 rounded-full"></div>
                        <div class="w-1.5 h-10 bg-on-primary rounded-full"></div>
                        <div class="w-1.5 h-7 bg-primary-container/50 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
