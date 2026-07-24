<header 
    x-data="{ scrolled: false }" 
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
    :class="scrolled ? 'bg-white/90 backdrop-blur-md border-b border-neutral-100 py-4 shadow-sm' : 'bg-transparent py-6'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 ease-luxury"
>
    <div class="max-w-7xl mx-auto px-6 md:px-12 flex items-center justify-between">
        
        <!-- Logo -->
        <a href="/" class="group flex items-center gap-1.5 z-50">
            <span class="font-extrabold text-2xl tracking-[-0.04em] text-brand-text group-hover:opacity-85 transition-opacity">
                B<span class="font-normal italic">RILLIANT</span>.
            </span>
        </a>

        <!-- Desktop Navigation Menu -->
        <nav class="hidden md:flex items-center gap-8">
            <a href="/" class="text-xs uppercase tracking-widest text-brand-text hover:text-brand-accent transition-colors font-medium relative py-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:origin-left">Home</a>
            <a href="/collection" class="text-xs uppercase tracking-widest text-brand-text hover:text-brand-accent transition-colors font-medium relative py-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:origin-left">Collection</a>
            <a href="/lookbook" class="text-xs uppercase tracking-widest text-brand-text hover:text-brand-accent transition-colors font-medium relative py-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:origin-left">Lookbook</a>
            <a href="/contact" class="text-xs uppercase tracking-widest text-brand-text hover:text-brand-accent transition-colors font-medium relative py-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:origin-left">Contact</a>
        </nav>

        <!-- Explore Button (Desktop) -->
        <div class="hidden md:flex items-center">
            <a href="/collection" class="group relative px-6 py-2.5 text-xs font-semibold uppercase tracking-widest text-white bg-brand-primary overflow-hidden border border-brand-primary transition-all duration-300 hover:text-brand-primary">
                <span class="absolute inset-0 w-full h-full bg-white scale-x-0 group-hover:scale-x-100 origin-right transition-transform duration-300 ease-luxury"></span>
                <span class="relative z-10">Explore Collection</span>
            </a>
        </div>

        <!-- Mobile Menu Toggle Button -->
        <button 
            @click="mobileMenuOpen = !mobileMenuOpen" 
            class="md:hidden flex flex-col justify-between w-6 h-4 z-50 focus:outline-none"
            aria-label="Toggle Menu"
        >
            <span :class="mobileMenuOpen ? 'rotate-45 translate-y-1.5 bg-brand-text' : 'bg-brand-text'" class="w-full h-[1.5px] transition-transform duration-300"></span>
            <span :class="mobileMenuOpen ? 'opacity-0' : 'bg-brand-text'" class="w-full h-[1.5px] transition-opacity duration-300"></span>
            <span :class="mobileMenuOpen ? '-rotate-45 -translate-y-1.5 bg-brand-text' : 'bg-brand-text'" class="w-full h-[1.5px] transition-transform duration-300"></span>
        </button>

    </div>

    <!-- Mobile Drawer Menu Overlay -->
    <div 
        x-show="mobileMenuOpen" 
        x-transition:enter="transition-opacity duration-300 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-200 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 md:hidden"
        @click="mobileMenuOpen = false"
        style="display: none;"
    ></div>

    <!-- Mobile Drawer Panel -->
    <div 
        x-show="mobileMenuOpen"
        x-transition:enter="transition-transform duration-300 ease-out"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-300 ease-in"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed top-0 right-0 bottom-0 w-4/5 max-w-sm bg-white shadow-2xl z-40 p-8 pt-24 md:hidden flex flex-col justify-between"
        style="display: none;"
    >
        <nav class="flex flex-col gap-6">
            <a 
                href="/" 
                @click="mobileMenuOpen = false"
                class="text-lg font-medium tracking-wide text-brand-text hover:text-brand-accent transition-colors"
            >
                Home
            </a>
            <a 
                href="/collection" 
                @click="mobileMenuOpen = false"
                class="text-lg font-medium tracking-wide text-brand-text hover:text-brand-accent transition-colors"
            >
                Collection
            </a>
            <a 
                href="/lookbook" 
                @click="mobileMenuOpen = false"
                class="text-lg font-medium tracking-wide text-brand-text hover:text-brand-accent transition-colors"
            >
                Lookbook
            </a>
            <a 
                href="/contact" 
                @click="mobileMenuOpen = false"
                class="text-lg font-medium tracking-wide text-brand-text hover:text-brand-accent transition-colors"
            >
                Contact
            </a>
        </nav>

        <div>
            <a 
                href="/collection" 
                @click="mobileMenuOpen = false"
                class="block text-center w-full py-4 text-xs font-semibold uppercase tracking-widest text-white bg-brand-primary border border-brand-primary transition-all duration-300 hover:bg-transparent hover:text-brand-primary"
            >
                Explore Collection
            </a>
        </div>
    </div>
</header>
