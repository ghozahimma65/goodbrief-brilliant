<section class="relative bg-brand-bg min-h-screen flex items-center pt-24 pb-16 md:py-32 overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none">
        <div class="absolute -top-48 -right-48 w-96 h-96 rounded-full bg-brand-primary blur-3xl"></div>
        <div class="absolute -bottom-48 -left-48 w-96 h-96 rounded-full bg-brand-accent blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Text Content -->
            <div class="lg:col-span-7 flex flex-col justify-center animate-fade-in-up">
                
                <!-- Small luxury tag -->
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-8 h-[1px] bg-brand-accent"></span>
                    <span class="text-xs uppercase tracking-[0.2em] font-semibold text-brand-accent">Atelier Collection 2026</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extralight tracking-[-0.03em] leading-[1.05] text-brand-text mb-8">
                    Crafted For<br>
                    <span class="font-normal italic text-brand-primary">Modern Professionals</span>.
                </h1>

                <!-- Subheading -->
                <p class="text-base sm:text-lg text-brand-accent font-light leading-relaxed max-w-xl mb-12">
                    Premium business clothing designed for professionals who value confidence, comfort, and timeless elegance. Every piece represents our signature minimal aesthetic and structured tailoring.
                </p>

                <!-- Call to Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Explore Button -->
                    <a href="#collection" class="group relative px-8 py-4.5 text-xs font-semibold uppercase tracking-widest text-white bg-brand-primary overflow-hidden border border-brand-primary transition-all duration-300 hover:text-brand-primary text-center">
                        <span class="absolute inset-0 w-full h-full bg-white scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 ease-luxury"></span>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Explore Collection
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"></path>
                            </svg>
                        </span>
                    </a>
                    
                    <!-- Learn More Button -->
                    <a href="#about" class="group relative px-8 py-4.5 text-xs font-semibold uppercase tracking-widest text-brand-text border border-brand-primary/20 overflow-hidden transition-all duration-300 hover:border-brand-primary text-center">
                        <span class="absolute inset-0 w-full h-full bg-brand-secondary scale-x-0 group-hover:scale-x-100 origin-right transition-transform duration-500 ease-luxury"></span>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Learn More
                        </span>
                    </a>
                </div>

                <!-- Highlight stats/details -->
                <div class="grid grid-cols-3 gap-8 mt-16 pt-8 border-t border-neutral-100">
                    <div>
                        <p class="text-2xl font-light text-brand-text">100%</p>
                        <p class="text-[10px] uppercase tracking-wider text-brand-accent mt-1">Italian Wool</p>
                    </div>
                    <div>
                        <p class="text-2xl font-light text-brand-text">Bespoke</p>
                        <p class="text-[10px] uppercase tracking-wider text-brand-accent mt-1">Tailoring</p>
                    </div>
                    <div>
                        <p class="text-2xl font-light text-brand-text">Global</p>
                        <p class="text-[10px] uppercase tracking-wider text-brand-accent mt-1">Shipping</p>
                    </div>
                </div>

            </div>

            <!-- Hero Image Column -->
            <div class="lg:col-span-5 flex justify-center lg:justify-end animate-fade-in delay-200">
                <div class="relative w-full aspect-[4/5] max-w-md sm:max-w-lg lg:max-w-full overflow-hidden rounded-2xl shadow-2xl group">
                    <!-- Subtle border effect -->
                    <div class="absolute inset-0 border border-white/20 rounded-2xl z-10 pointer-events-none"></div>
                    
                    <!-- Main Image -->
                    <img 
                        src="{{ asset('images/hero_fashion.jpg') }}" 
                        alt="Brilliant Modern Tailoring" 
                        class="w-full h-full object-cover transition-transform duration-1000 ease-luxury group-hover:scale-105"
                        loading="eager"
                    />

                    <!-- Editorial floating tag -->
                    <div class="absolute bottom-6 left-6 z-20 bg-white/90 backdrop-blur-md px-6 py-4 shadow-lg rounded-xl border border-white/50 max-w-[200px] transition-transform duration-500 group-hover:-translate-y-1">
                        <p class="text-[10px] uppercase tracking-widest text-brand-accent font-semibold">Signature Look</p>
                        <p class="text-xs font-semibold text-brand-text mt-1">Double-Breasted Cashmere Blazer</p>
                        <a href="#collection" class="inline-flex items-center gap-1 text-[10px] font-semibold text-brand-primary mt-2 uppercase tracking-wider hover:opacity-80 transition-opacity">
                            View details
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
