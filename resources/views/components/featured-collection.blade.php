<section id="collection" class="bg-brand-bg py-24 md:py-32 border-t border-neutral-100">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                    The Modern Wardrobe
                </span>
                <h2 class="text-3xl md:text-4xl font-light tracking-tight text-brand-text mt-3">
                    Featured Collection
                </h2>
            </div>
            <div>
                <p class="text-sm text-brand-accent max-w-md font-light leading-relaxed">
                    A curated selection of timeless staples, engineered for versatility, comfort, and a lifetime of confident style.
                </p>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
            
            <!-- Card 1 -->
            <x-product-card 
                image="images/prod_blazer.jpg"
                name="Structured Wool Blazer"
                description="An elegant, slim-fitting blazer tailored from fine Italian virgin wool with a subtle modern structure."
                category="Blazers"
                price="$380.00"
            />

            <!-- Card 2 -->
            <x-product-card 
                image="images/prod_trousers.jpg"
                name="Pleated Tailored Trousers"
                description="High-rise trousers designed with crisp front creases, tailored pockets, and a clean, relaxed drape."
                category="Trousers"
                price="$220.00"
            />

            <!-- Card 3 -->
            <x-product-card 
                image="images/prod_knitwear.jpg"
                name="Cashmere Crewneck Sweater"
                description="Ultra-soft crewneck sweater crafted from ethically sourced Mongolian cashmere for lightweight warmth."
                category="Knitwear"
                price="$290.00"
            />

            <!-- Card 4 -->
            <x-product-card 
                image="images/prod_coat.jpg"
                name="Double-Breasted Wool Overcoat"
                description="A heavy winter overcoat featuring a classic double-breasted structure and structured peak lapels."
                category="Outerwear"
                price="$490.00"
            />

            <!-- Card 5 -->
            <x-product-card 
                image="images/prod_shirt.jpg"
                name="Cotton Poplin Oxford Shirt"
                description="Classic regular-fit dress shirt tailored from breathable, premium organic cotton poplin."
                category="Shirts"
                price="$130.00"
            />

            <!-- Card 6 -->
            <x-product-card 
                image="images/prod_boots.jpg"
                name="Italian Leather Chelsea Boots"
                description="Handcrafted boots made of premium full-grain Italian leather, featuring elasticated side panels."
                category="Footwear"
                price="$310.00"
            />

        </div>

        <!-- Bottom Action link -->
        <div class="mt-16 text-center">
            <a href="#collection" class="group inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-widest text-brand-text hover:text-brand-accent transition-colors duration-300">
                View All Collection
                <span class="w-12 h-[1px] bg-brand-primary group-hover:w-16 transition-all duration-300"></span>
            </a>
        </div>

    </div>
</section>
