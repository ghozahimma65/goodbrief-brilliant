<x-layouts.app>
    <x-slot:title>Lookbook | Brilliant Atelier</x-slot:title>

    <div class="bg-brand-bg min-h-screen pt-32 pb-24 md:py-40">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            
            <!-- Page Header -->
            <div class="text-center max-w-xl mx-auto mb-16 md:mb-24">
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                    Atelier Editorial
                </span>
                <h1 class="text-4xl md:text-5xl font-light tracking-tight text-brand-text mt-3">
                    A Study In Structure
                </h1>
                <p class="text-xs uppercase tracking-widest text-brand-accent mt-4 font-semibold">
                    Lookbook 2026 &bull; Photographed in Milan
                </p>
            </div>

            <!-- Full Width Hero Visual -->
            <div class="relative w-full aspect-[16/9] overflow-hidden rounded-2xl mb-24 shadow-lg group">
                <img 
                    src="{{ asset('images/lookbook_1.jpg') }}" 
                    alt="Brilliant Editorial Lookbook" 
                    class="w-full h-full object-cover transition-transform duration-1000 ease-luxury group-hover:scale-102"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/0 to-black/0"></div>
                <div class="absolute bottom-8 left-8 text-white">
                    <p class="text-[10px] uppercase tracking-widest font-semibold opacity-80">Look 01</p>
                    <h3 class="text-lg font-light mt-1">Double-Breasted Wool Overcoat Suit Set</h3>
                </div>
            </div>

            <!-- Philosophy Quote Block -->
            <div class="max-w-3xl mx-auto text-center my-28 md:my-40 space-y-6">
                <span class="text-3xl text-brand-accent/30 font-serif block">“</span>
                <p class="text-lg md:text-2xl font-light text-brand-text leading-relaxed tracking-tight">
                    Luxury is not about abundance. It is about the careful elimination of the unnecessary, leaving only absolute clarity of form and composition.
                </p>
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-brand-accent block pt-4">
                    &mdash; Brilliant Design Manifesto
                </span>
            </div>

            <!-- Lookbook Alternating Story Sections -->
            <div class="space-y-32 md:space-y-48">
                
                <!-- Section 1: Image Right, Text Left -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                    <div class="lg:col-span-5 space-y-6">
                        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                            Chapter I
                        </span>
                        <h2 class="text-3xl md:text-4xl font-light tracking-tight text-brand-text leading-tight">
                            The Geometry of Tailoring
                        </h2>
                        <p class="text-sm text-brand-accent font-light leading-relaxed">
                            We explore the intersection of architectonic lines and soft, fluid textiles. A suit is not merely an outfit; it is a structural companion that mirrors the posture of confidence. Every seam is calculated to accent natural lines without constraints.
                        </p>
                        <div class="pt-4">
                            <a href="/collection" class="group inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-widest text-brand-text">
                                Explore Blazers
                                <span class="w-8 h-[1px] bg-brand-primary group-hover:w-12 transition-all duration-300"></span>
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-7">
                        <div class="relative aspect-[4/5] sm:aspect-[3/2] overflow-hidden rounded-2xl bg-brand-secondary shadow-md group">
                            <img 
                                src="{{ asset('images/lookbook_2.jpg') }}" 
                                alt="Brilliant Design Study" 
                                class="w-full h-full object-cover transition-transform duration-1000 ease-luxury group-hover:scale-103"
                            />
                        </div>
                    </div>
                </div>

                <!-- Section 2: Image Left, Text Right -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                    <div class="lg:col-span-7 order-last lg:order-first">
                        <div class="relative aspect-[4/5] sm:aspect-[3/2] overflow-hidden rounded-2xl bg-brand-secondary shadow-md group">
                            <img 
                                src="{{ asset('images/lookbook_3.jpg') }}" 
                                alt="Tactile Realism Lookbook" 
                                class="w-full h-full object-cover transition-transform duration-1000 ease-luxury group-hover:scale-103"
                            />
                        </div>
                    </div>
                    <div class="lg:col-span-5 space-y-6">
                        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                            Chapter II
                        </span>
                        <h2 class="text-3xl md:text-4xl font-light tracking-tight text-brand-text leading-tight">
                            Tactile Realism
                        </h2>
                        <p class="text-sm text-brand-accent font-light leading-relaxed">
                            Sourcing certified long-grain cashmere and high-twist wool allows us to produce pieces that resist wear, retaining their crisp form and premium skin feel over decades. Texture and weight are balanced to drape effortlessly.
                        </p>
                        <div class="pt-4">
                            <a href="/collection" class="group inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-widest text-brand-text">
                                Explore Coats
                                <span class="w-8 h-[1px] bg-brand-primary group-hover:w-12 transition-all duration-300"></span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Outro Section -->
            <div class="mt-40 text-center border-t border-neutral-100 pt-24 max-w-xl mx-auto space-y-8">
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                    The Collection
                </span>
                <h2 class="text-3xl font-light text-brand-text">
                    Experience the Full Lineup
                </h2>
                <p class="text-sm text-brand-accent font-light leading-relaxed">
                    Designed to transition effortlessly between boardrooms and formal settings. Built around clean geometry and fine textiles.
                </p>
                <div>
                    <a href="/collection" class="group relative inline-block px-10 py-4.5 text-xs font-semibold uppercase tracking-widest text-white bg-brand-primary overflow-hidden border border-brand-primary transition-all duration-300 hover:text-brand-primary">
                        <span class="absolute inset-0 w-full h-full bg-white scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 ease-luxury"></span>
                        <span class="relative z-10">Shop Collection</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
