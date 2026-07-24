<x-layouts.app>
    <x-slot:title>Collection | Brilliant Atelier</x-slot:title>

    <div 
        x-data="{ 
            search: '', 
            activeCategory: 'all', 
            sortBy: 'newest', 
            products: {{ json_encode($products) }},
            get filteredProducts() {
                return this.products
                    .filter(product => {
                        const matchCat = this.activeCategory === 'all' || product.category.toLowerCase() === this.activeCategory.toLowerCase();
                        const matchSearch = product.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                            product.description.toLowerCase().includes(this.search.toLowerCase()) ||
                                            product.category.toLowerCase().includes(this.search.toLowerCase());
                        return matchCat && matchSearch;
                    })
                    .sort((a, b) => {
                        if (this.sortBy === 'price-low') {
                            return a.price_num - b.price_num;
                        } else if (this.sortBy === 'price-high') {
                            return b.price_num - a.price_num;
                        } else if (this.sortBy === 'alpha') {
                            return a.name.localeCompare(b.name);
                        } else {
                            return new Date(b.date) - new Date(a.date);
                        }
                    });
            }
        }" 
        class="bg-brand-bg min-h-screen pt-32 pb-24 md:py-40"
    >
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            
            <!-- Page Header -->
            <div class="mb-16 md:mb-20 text-center md:text-left">
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                    Atelier Garments
                </span>
                <h1 class="text-4xl md:text-5xl font-light tracking-tight text-brand-text mt-3">
                    The Collection
                </h1>
                <p class="text-sm text-brand-accent font-light mt-3 max-w-lg leading-relaxed">
                    Explore our cohesive range of wardrobe essentials. Clean silhouettes engineered for the modern professional.
                </p>
            </div>

            <!-- Controls Panel -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 pb-8 border-b border-neutral-100 mb-12">
                
                <!-- Category Filter -->
                <div class="flex items-center overflow-x-auto pb-4 lg:pb-0 scrollbar-none gap-2 sm:gap-4 -mx-6 px-6 lg:mx-0 lg:px-0">
                    <button 
                        @click="activeCategory = 'all'" 
                        :class="activeCategory === 'all' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        All
                    </button>
                    <button 
                        @click="activeCategory = 'suits'" 
                        :class="activeCategory === 'suits' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        Suits
                    </button>
                    <button 
                        @click="activeCategory = 'blazers'" 
                        :class="activeCategory === 'blazers' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        Blazers
                    </button>
                    <button 
                        @click="activeCategory = 'shirts'" 
                        :class="activeCategory === 'shirts' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        Shirts
                    </button>
                    <button 
                        @click="activeCategory = 'trousers'" 
                        :class="activeCategory === 'trousers' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        Trousers
                    </button>
                    <button 
                        @click="activeCategory = 'accessories'" 
                        :class="activeCategory === 'accessories' ? 'bg-brand-primary text-white border-brand-primary' : 'bg-transparent text-brand-text border-neutral-200 hover:border-brand-primary'"
                        class="px-5 py-2 text-[10px] uppercase tracking-widest font-semibold border rounded-full transition-all duration-300 whitespace-nowrap"
                    >
                        Accessories
                    </button>
                </div>

                <!-- Search & Sort Row -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 lg:w-auto">
                    <!-- Search Input -->
                    <div class="relative flex-grow sm:w-64">
                        <input 
                            type="text" 
                            x-model="search" 
                            placeholder="Search collection..."
                            class="w-full pl-10 pr-4 py-2.5 text-xs text-brand-text bg-white border border-neutral-200 rounded-lg focus:outline-none focus:border-brand-primary placeholder:text-neutral-400 transition-colors"
                        />
                        <span class="absolute left-3.5 top-3 text-neutral-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z"></path>
                            </svg>
                        </span>
                        <!-- Clear Search -->
                        <button 
                            x-show="search.length > 0" 
                            @click="search = ''"
                            class="absolute right-3 top-3 text-neutral-400 hover:text-brand-text"
                            style="display: none;"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- Sorting -->
                    <div class="relative sm:w-48">
                        <select 
                            x-model="sortBy"
                            class="w-full px-4 py-2.5 text-xs text-brand-text bg-white border border-neutral-200 rounded-lg focus:outline-none focus:border-brand-primary appearance-none cursor-pointer"
                        >
                            <option value="newest">Sort by: Newest</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="alpha">Alphabetical</option>
                        </select>
                        <span class="absolute right-3.5 top-3.5 pointer-events-none text-neutral-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path></svg>
                        </span>
                    </div>
                </div>

            </div>

            <!-- Empty State -->
            <div 
                x-show="filteredProducts.length === 0" 
                class="text-center py-20 bg-white border border-neutral-100 rounded-2xl p-8"
                style="display: none;"
            >
                <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center bg-brand-secondary rounded-full text-brand-accent">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-brand-text uppercase tracking-wider mb-2">No items match your criteria</h3>
                <p class="text-xs text-brand-accent font-light max-w-sm mx-auto leading-relaxed mb-8">
                    We couldn't find any products matching your search term or active filter. Try resetting your settings.
                </p>
                <button 
                    @click="search = ''; activeCategory = 'all'; sortBy = 'newest'"
                    class="px-6 py-3 text-[10px] uppercase tracking-widest font-semibold text-white bg-brand-primary border border-brand-primary transition-all duration-300 hover:bg-transparent hover:text-brand-primary rounded-lg"
                >
                    Clear All Filters
                </button>
            </div>

            <!-- Product Grid -->
            <div 
                x-show="filteredProducts.length > 0"
                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-8 gap-y-16"
            >
                <template x-for="product in filteredProducts" :key="product.slug">
                    <div class="group flex flex-col justify-between h-full bg-white transition-all duration-300 animate-fade-in">
                        
                        <!-- Image Area -->
                        <a :href="'/collection/' + product.slug" class="relative w-full aspect-[3/4] overflow-hidden rounded-xl bg-brand-secondary block">
                            <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10 pointer-events-none"></div>
                            
                            <img 
                                :src="'/' + product.image" 
                                :alt="product.name" 
                                class="w-full h-full object-cover transition-transform duration-700 ease-luxury group-hover:scale-105"
                                loading="lazy"
                            />
                            
                            <!-- New In tag -->
                            <div class="absolute top-4 left-4 z-20">
                                <span class="bg-white/90 backdrop-blur-md text-[9px] font-bold tracking-[0.15em] uppercase text-brand-text px-3 py-1.5 rounded-full shadow-sm">
                                    Atelier
                                </span>
                            </div>
                        </a>

                        <!-- Product details -->
                        <div class="pt-5 pb-2 flex flex-col flex-grow">
                            <!-- Category -->
                            <span x-text="product.category" class="text-[10px] font-bold tracking-[0.2em] uppercase text-brand-accent"></span>

                            <!-- Title -->
                            <h3 class="text-sm font-semibold text-brand-text mt-2 group-hover:text-brand-accent transition-colors duration-300">
                                <a :href="'/collection/' + product.slug" x-text="product.name"></a>
                            </h3>

                            <!-- Description -->
                            <p x-text="product.description" class="text-xs text-brand-accent font-light mt-1.5 line-clamp-2 leading-relaxed"></p>

                            <!-- Price -->
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-neutral-100/50">
                                <span x-text="product.price" class="text-sm font-bold text-brand-primary"></span>
                                <a :href="'/collection/' + product.slug" class="text-xs uppercase font-semibold tracking-widest text-brand-text hover:text-brand-accent transition-colors">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                </template>
            </div>

        </div>
    </div>
</x-layouts.app>
