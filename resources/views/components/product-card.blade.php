@props([
    'image',
    'name',
    'description',
    'category',
    'price'
])

<div class="group flex flex-col justify-between h-full bg-white transition-all duration-300">
    <div class="relative w-full aspect-[3/4] overflow-hidden rounded-xl bg-brand-secondary">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10 pointer-events-none"></div>

        <!-- Image -->
        <img 
            src="{{ asset($image) }}" 
            alt="{{ $name }}" 
            class="w-full h-full object-cover transition-transform duration-700 ease-luxury group-hover:scale-105"
            loading="lazy"
        />

        <!-- Floating Badge -->
        <div class="absolute top-4 left-4 z-20">
            <span class="bg-white/90 backdrop-blur-md text-[9px] font-bold tracking-[0.15em] uppercase text-brand-text px-3 py-1.5 rounded-full shadow-sm">
                New In
            </span>
        </div>

        <!-- Quick View Overlay (Micro Interaction) -->
        <div class="absolute bottom-4 left-4 right-4 z-20 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 ease-luxury">
            <button class="w-full py-3 bg-white/90 backdrop-blur-md hover:bg-brand-primary hover:text-white transition-all duration-300 text-[10px] uppercase tracking-widest font-semibold text-brand-text shadow-lg rounded-lg">
                Quick View
            </button>
        </div>
    </div>

    <!-- Product Info -->
    <div class="pt-5 pb-2 flex flex-col flex-grow">
        <!-- Category -->
        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-brand-accent">
            {{ $category }}
        </span>

        <!-- Title -->
        <h3 class="text-sm font-semibold text-brand-text mt-2 group-hover:text-brand-accent transition-colors duration-300">
            {{ $name }}
        </h3>

        <!-- Description -->
        <p class="text-xs text-brand-accent font-light mt-1.5 line-clamp-2 leading-relaxed">
            {{ $description }}
        </p>

        <!-- Price & Action -->
        <div class="mt-auto pt-4 flex items-center justify-between border-t border-neutral-100/50">
            <span class="text-sm font-bold text-brand-primary">
                {{ $price }}
            </span>
            <button class="text-brand-text hover:text-brand-accent transition-colors p-1" aria-label="Add to wishlist">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
