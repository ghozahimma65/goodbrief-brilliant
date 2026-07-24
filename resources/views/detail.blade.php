<x-layouts.app>
    <x-slot:title>{{ $product['name'] }} | Brilliant Atelier</x-slot:title>

    <div 
        x-data="{ 
            activeImage: '/{{ $product['image'] }}', 
            selectedSize: '',
            openFabric: false,
            openCare: false
        }" 
        class="bg-brand-bg min-h-screen pt-32 pb-24 md:py-40"
    >
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2.5 text-[9px] font-bold tracking-[0.25em] uppercase text-brand-accent mb-12">
                <a href="/" class="hover:text-brand-text transition-colors">Home</a>
                <span class="text-neutral-300">/</span>
                <a href="/collection" class="hover:text-brand-text transition-colors">Collection</a>
                <span class="text-neutral-300">/</span>
                <span class="text-brand-text">{{ $product['category'] }}</span>
            </nav>

            <!-- Product Showcase -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">
                
                <!-- Left Side: Interactive Gallery -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Hero Active Image -->
                    <div class="relative aspect-[3/4] overflow-hidden rounded-2xl bg-brand-secondary shadow-md group">
                        <img 
                            :src="activeImage" 
                            alt="{{ $product['name'] }}" 
                            class="w-full h-full object-cover transition-transform duration-1000 ease-luxury group-hover:scale-102"
                        />
                    </div>

                    <!-- Thumbnails Grid -->
                    <div class="grid grid-cols-3 gap-4">
                        @foreach ($product['images'] as $img)
                            <button 
                                @click="activeImage = '/{{ $img }}'" 
                                :class="activeImage === '/{{ $img }}' ? 'border-brand-primary ring-1 ring-brand-primary' : 'border-transparent opacity-70 hover:opacity-100'"
                                class="aspect-[3/4] overflow-hidden rounded-xl bg-brand-secondary border transition-all duration-300"
                            >
                                <img 
                                    src="/{{ $img }}" 
                                    alt="Gallery Thumbnail" 
                                    class="w-full h-full object-cover"
                                />
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Right Side: Product Details & Configurator -->
                <div class="lg:col-span-5 flex flex-col justify-center">
                    
                    <!-- Category -->
                    <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                        {{ $product['category'] }}
                    </span>

                    <!-- Product Name -->
                    <h1 class="text-3xl md:text-4xl font-light tracking-tight text-brand-text mt-3 mb-6">
                        {{ $product['name'] }}
                    </h1>

                    <!-- Price -->
                    <p class="text-xl font-bold text-brand-primary mb-8">
                        {{ $product['price'] }}
                    </p>

                    <!-- Short Description -->
                    <p class="text-sm text-brand-accent font-light leading-relaxed mb-8">
                        {{ $product['description'] }}
                    </p>

                    <!-- Sizing Configurator -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs uppercase tracking-widest font-semibold text-brand-text">Select Size</span>
                            <button class="text-[10px] uppercase tracking-widest text-brand-accent underline hover:text-brand-text font-semibold">Size Guide</button>
                        </div>
                        
                        <div class="flex flex-wrap gap-3">
                            @foreach ($product['sizes'] as $size)
                                <button 
                                    @click="selectedSize = '{{ $size }}'"
                                    :class="selectedSize === '{{ $size }}' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                                    class="px-5 py-3 text-xs font-semibold border rounded-lg transition-all duration-300"
                                >
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Buy CTA button -->
                    <button class="w-full py-4.5 bg-brand-primary text-white text-xs font-bold uppercase tracking-widest hover:opacity-90 transition-opacity rounded-lg shadow-lg">
                        Add to Bag
                    </button>

                    <!-- Information Accordions (Micro Interactions) -->
                    <div class="mt-12 space-y-4 border-t border-neutral-100 pt-6">
                        
                        <!-- Accordion 1: Fabric Info -->
                        <div class="border-b border-neutral-100 pb-4">
                            <button 
                                @click="openFabric = !openFabric" 
                                class="w-full flex items-center justify-between py-2 text-xs uppercase tracking-widest font-semibold text-brand-text focus:outline-none"
                            >
                                <span>Fabric & Composition</span>
                                <svg 
                                    :class="openFabric ? 'rotate-180' : ''"
                                    class="w-4.5 h-4.5 text-brand-accent transition-transform duration-300" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24" 
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div 
                                x-show="openFabric" 
                                x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-40"
                                x-transition:leave="transition-all ease-in duration-200"
                                x-transition:leave-start="opacity-100 max-h-40"
                                x-transition:leave-end="opacity-0 max-h-0"
                                class="overflow-hidden mt-3"
                                style="display: none;"
                            >
                                <p class="text-xs text-brand-accent font-light leading-relaxed">
                                    {{ $product['fabric'] }} Sourced from premium luxury textile manufacturers. Built for shape retention and breathable comfort.
                                </p>
                            </div>
                        </div>

                        <!-- Accordion 2: Care Instructions -->
                        <div class="border-b border-neutral-100 pb-4">
                            <button 
                                @click="openCare = !openCare" 
                                class="w-full flex items-center justify-between py-2 text-xs uppercase tracking-widest font-semibold text-brand-text focus:outline-none"
                            >
                                <span>Product Care</span>
                                <svg 
                                    :class="openCare ? 'rotate-180' : ''"
                                    class="w-4.5 h-4.5 text-brand-accent transition-transform duration-300" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24" 
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div 
                                x-show="openCare" 
                                x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-40"
                                x-transition:leave="transition-all ease-in duration-200"
                                x-transition:leave-start="opacity-100 max-h-40"
                                x-transition:leave-end="opacity-0 max-h-0"
                                class="overflow-hidden mt-3"
                                style="display: none;"
                            >
                                <p class="text-xs text-brand-accent font-light leading-relaxed">
                                    {{ $product['care'] }} Proper maintenance doubles the lifespan of premium fabrics.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Related Products Section -->
            <div class="mt-28 md:mt-40 border-t border-neutral-100 pt-20">
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent block text-center mb-4">
                    Complete The Look
                </span>
                <h2 class="text-2xl md:text-3xl font-light text-brand-text text-center mb-16">
                    Related Products
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($related as $rel)
                        <x-product-card 
                            image="{{ $rel['image'] }}"
                            name="{{ $rel['name'] }}"
                            description="{{ $rel['description'] }}"
                            category="{{ $rel['category'] }}"
                            price="{{ $rel['price'] }}"
                        />
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
