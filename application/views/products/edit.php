<div class="p-10 max-w-6xl mx-auto w-full">
    <div class="flex items-center justify-between mb-10">
        <div>
            <nav class="flex items-center gap-2 text-sm text-outline mb-2">
                <span>Products</span>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <span class="text-on-surface font-medium">Edit Product</span>
            </nav>
            <h1 class="text-3xl font-bold text-on-surface font-headline tracking-tight"><?php echo $product['title']; ?></h1>
        </div>
        <div class="flex gap-3">
            <button class="px-6 py-2.5 rounded-xl text-sm font-medium text-secondary hover:bg-surface-container-high transition-colors">Discard</button>
            <button class="px-8 py-2.5 rounded-xl text-sm font-semibold bg-primary text-on-primary shadow-lg shadow-primary/20 hover:bg-primary-dim transition-all active:scale-95">Save Changes</button>
        </div>
    </div>
    <div class="grid grid-cols-12 gap-8">
        <div class="col-span-12 lg:col-span-8 space-y-8">
            <section class="bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
                <h3 class="text-lg font-bold font-headline mb-6 text-on-surface">General Information</h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Product Title</label>
                        <input class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-lg font-medium text-on-surface bg-transparent" placeholder="Enter product name" type="text" value="<?php echo $product['title']; ?>"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Description</label>
                        <textarea class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-on-surface bg-transparent resize-none" placeholder="Detailed product description..." rows="4"><?php echo $product['description']; ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Category</label>
                            <select class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-on-surface bg-transparent">
                                <option <?php echo $product['category'] == 'Hardware & Computing' ? 'selected' : ''; ?>>Hardware & Computing</option>
                                <option <?php echo $product['category'] == 'Peripherals' ? 'selected' : ''; ?>>Peripherals</option>
                                <option <?php echo $product['category'] == 'Software Licenses' ? 'selected' : ''; ?>>Software Licenses</option>
                                <option <?php echo $product['category'] == 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Brand</label>
                            <input class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-on-surface bg-transparent" type="text" value="<?php echo $product['brand']; ?>"/>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
                <h3 class="text-lg font-bold font-headline mb-6 text-on-surface">Pricing & Inventory</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Base Price ($)</label>
                        <input class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-xl font-bold text-primary bg-transparent" type="number" value="<?php echo $product['base_price']; ?>"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Discount Price ($)</label>
                        <input class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-xl font-bold text-on-surface bg-transparent" type="number" value="<?php echo $product['discount_price']; ?>"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-outline uppercase tracking-wider mb-2">Stock Quantity</label>
                        <input class="w-full border-0 border-b-2 border-surface-container-high focus:ring-0 focus:border-primary transition-all px-0 py-2 text-xl font-bold text-on-surface bg-transparent" type="number" value="<?php echo $product['stock']; ?>"/>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-span-12 lg:col-span-4 space-y-8">
            <section class="bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold font-headline text-on-surface">Visibility</h3>
                    <span class="px-3 py-1 bg-primary-fixed text-on-primary-container text-[10px] font-extrabold uppercase tracking-widest rounded-full"><?php echo $product['status']; ?></span>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">visibility</span>
                            <span class="text-sm font-semibold">Online Store</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input <?php echo $product['visibility'] ? 'checked' : ''; ?> class="sr-only peer" type="checkbox"/>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-4 border-2 border-dashed border-surface-container-high rounded-xl">
                        <div class="flex items-center gap-3 opacity-50">
                            <span class="material-symbols-outlined">schedule</span>
                            <span class="text-sm font-semibold">Schedule Launch</span>
                        </div>
                        <span class="material-symbols-outlined text-outline cursor-pointer">add_circle</span>
                    </div>
                </div>
            </section>
            <section class="bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_12px_32px_rgba(42,52,57,0.04)]">
                <h3 class="text-lg font-bold font-headline mb-6 text-on-surface">Visual Assets</h3>
                <div class="space-y-4">
                    <div class="aspect-square w-full rounded-2xl overflow-hidden bg-surface-container relative group">
                        <img class="w-full h-full object-cover" src="<?php echo $product['main_image']; ?>" alt="Product Main Preview"/>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur text-white flex items-center justify-center hover:bg-white hover:text-primary transition-all">
                                <span class="material-symbols-outlined">edit</span>
                            </button>
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur text-white flex items-center justify-center hover:bg-red-500 transition-all">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <?php foreach($product['thumbnails'] as $thumb): ?>
                        <div class="aspect-square rounded-xl bg-surface-container overflow-hidden border-2 border-white shadow-sm">
                            <img class="w-full h-full object-cover" src="<?php echo $thumb; ?>" alt="Product Thumbnail"/>
                        </div>
                        <?php endforeach; ?>
                        <button class="aspect-square rounded-xl border-2 border-dashed border-surface-container-high flex flex-col items-center justify-center gap-1 text-outline hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined">add</span>
                            <span class="text-[10px] font-bold uppercase tracking-tighter">Add</span>
                        </button>
                    </div>
                    <div class="pt-4">
                        <button class="w-full py-4 border-2 border-dashed border-primary/20 rounded-xl bg-primary/5 text-primary flex items-center justify-center gap-2 hover:bg-primary/10 transition-colors">
                            <span class="material-symbols-outlined">upload</span>
                            <span class="text-sm font-semibold">Upload Media Bundle</span>
                        </button>
                        <p class="text-[10px] text-center text-outline mt-3 leading-relaxed">Accepted formats: WEBP, PNG, JPG. Maximum file size: 10MB per asset.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <footer class="mt-12 flex justify-end items-center gap-8 py-8 border-t border-surface-container-high">
        <div class="flex items-center gap-2 text-xs text-outline">
            <span class="material-symbols-outlined text-sm">info</span>
            <span>Last edited by Administrator on Oct 24, 2023, 14:22 PM</span>
        </div>
        <div class="flex gap-4">
            <button class="px-6 py-2.5 rounded-xl text-sm font-medium text-secondary hover:bg-surface-container-high transition-colors">Discard</button>
            <button class="px-8 py-2.5 rounded-xl text-sm font-semibold bg-primary text-on-primary shadow-lg shadow-primary/20 hover:bg-primary-dim transition-all active:scale-95">Save Changes</button>
        </div>
    </footer>
</div>
