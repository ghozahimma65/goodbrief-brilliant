<x-layouts.app>
    <x-slot:title>Contact Us | Brilliant Atelier</x-slot:title>

    <div class="bg-brand-bg min-h-screen pt-32 pb-24 md:py-40">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            
            <!-- Page Header -->
            <div class="mb-16 md:mb-24 text-center md:text-left">
                <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-brand-accent">
                    Get In Touch
                </span>
                <h1 class="text-4xl md:text-5xl font-light tracking-tight text-brand-text mt-3">
                    Atelier Contact
                </h1>
                <p class="text-sm text-brand-accent font-light mt-3 max-w-lg leading-relaxed">
                    Connect with our customer care agents, showroom assistants, or corporate design office.
                </p>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-20 items-start">
                
                <!-- Left Side: Address, Hours & FAQ -->
                <div class="lg:col-span-7 space-y-16">
                    
                    <!-- Details Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-10">
                        <div class="space-y-4">
                            <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text">Showroom Address</h3>
                            <p class="text-xs sm:text-sm text-brand-accent font-light leading-relaxed">
                                Via Montenapoleone 27,<br>
                                20121 Milano,<br>
                                Italy
                            </p>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text">Showroom Hours</h3>
                            <p class="text-xs sm:text-sm text-brand-accent font-light leading-relaxed">
                                Monday &ndash; Friday: 10:00 &ndash; 19:00<br>
                                Saturday: 11:00 &ndash; 17:00<br>
                                Sunday: Closed
                            </p>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text">Digital Channels</h3>
                            <p class="text-xs sm:text-sm text-brand-accent font-light leading-relaxed">
                                General: <a href="mailto:atelier@brilliant.com" class="hover:text-brand-text transition-colors">atelier@brilliant.com</a><br>
                                Press: <a href="mailto:press@brilliant.com" class="hover:text-brand-text transition-colors">press@brilliant.com</a><br>
                                Phone: <a href="tel:+3902123456" class="hover:text-brand-text transition-colors">+39 (02) 123 456</a>
                            </p>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text">Private Styling</h3>
                            <p class="text-xs sm:text-sm text-brand-accent font-light leading-relaxed">
                                Book private tailored appointments and styling consultations by emailing: <a href="mailto:concierge@brilliant.com" class="hover:text-brand-text transition-colors">concierge@brilliant.com</a>
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Section (Alpine) -->
                    <div x-data="{ activeFaq: null }" class="space-y-4 pt-12 border-t border-neutral-100">
                        <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text mb-8">Frequently Asked Questions</h3>

                        <!-- FAQ 1 -->
                        <div class="border-b border-neutral-100 pb-4">
                            <button 
                                @click="activeFaq = activeFaq === 1 ? null : 1" 
                                class="w-full flex items-center justify-between text-left text-xs uppercase tracking-wider font-semibold text-brand-text focus:outline-none"
                            >
                                <span>Where are Brilliant garments manufactured?</span>
                                <span x-text="activeFaq === 1 ? '&minus;' : '&plus;'" class="text-sm font-light text-brand-accent ml-4"></span>
                            </button>
                            <div 
                                x-show="activeFaq === 1" 
                                x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-24"
                                x-transition:leave="transition-all ease-in duration-200"
                                x-transition:leave-start="opacity-100 max-h-24"
                                x-transition:leave-end="opacity-0 max-h-0"
                                class="overflow-hidden mt-3"
                                style="display: none;"
                            >
                                <p class="text-xs text-brand-accent font-light leading-relaxed">
                                    All of our tailored suits and blazers are handcrafted in family-owned workshops in Northern Italy, while our shirts and accessories are crafted in historic mills in Japan and France.
                                </p>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="border-b border-neutral-100 pb-4">
                            <button 
                                @click="activeFaq = activeFaq === 2 ? null : 2" 
                                class="w-full flex items-center justify-between text-left text-xs uppercase tracking-wider font-semibold text-brand-text focus:outline-none"
                            >
                                <span>What is your shipping and return policy?</span>
                                <span x-text="activeFaq === 2 ? '&minus;' : '&plus;'" class="text-sm font-light text-brand-accent ml-4"></span>
                            </button>
                            <div 
                                x-show="activeFaq === 2" 
                                x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-24"
                                x-transition:leave="transition-all ease-in duration-200"
                                x-transition:leave-start="opacity-100 max-h-24"
                                x-transition:leave-end="opacity-0 max-h-0"
                                class="overflow-hidden mt-3"
                                style="display: none;"
                            >
                                <p class="text-xs text-brand-accent font-light leading-relaxed">
                                    We offer carbon-neutral worldwide express delivery. Returns are accepted within 30 days of delivery, provided the garment is in its original unworn condition with tags attached.
                                </p>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="border-b border-neutral-100 pb-4">
                            <button 
                                @click="activeFaq = activeFaq === 3 ? null : 3" 
                                class="w-full flex items-center justify-between text-left text-xs uppercase tracking-wider font-semibold text-brand-text focus:outline-none"
                            >
                                <span>Do you offer alterations?</span>
                                <span x-text="activeFaq === 3 ? '&minus;' : '&plus;'" class="text-sm font-light text-brand-accent ml-4"></span>
                            </button>
                            <div 
                                x-show="activeFaq === 3" 
                                x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-24"
                                x-transition:leave="transition-all ease-in duration-200"
                                x-transition:leave-start="opacity-100 max-h-24"
                                x-transition:leave-end="opacity-0 max-h-0"
                                class="overflow-hidden mt-3"
                                style="display: none;"
                            >
                                <p class="text-xs text-brand-accent font-light leading-relaxed">
                                    Complementary sleeve and trouser hem modifications are available for all purchases made directly through our Milano showroom. Reach out to concierge styling advisors for details.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Right Side: Contact Form & Map -->
                <div class="lg:col-span-5 space-y-12">
                    
                    <!-- Static Contact Form -->
                    <div class="bg-brand-secondary p-8 sm:p-10 rounded-2xl border border-neutral-100/50 shadow-sm">
                        <h3 class="text-xs uppercase tracking-widest font-semibold text-brand-text mb-8">Send an Inquiry</h3>
                        
                        <form @submit.prevent="alert('Thank you. Your message has been sent.')" class="space-y-6">
                            <!-- Name -->
                            <div class="flex flex-col">
                                <label for="name" class="text-[9px] uppercase tracking-wider text-brand-accent font-semibold mb-1">Full Name</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    required 
                                    placeholder="Alexander Mercer"
                                    class="border-b border-neutral-300 focus:border-brand-primary bg-transparent py-2 focus:outline-none text-xs text-brand-text placeholder:text-neutral-400 transition-colors"
                                />
                            </div>

                            <!-- Email -->
                            <div class="flex flex-col">
                                <label for="email" class="text-[9px] uppercase tracking-wider text-brand-accent font-semibold mb-1">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    required 
                                    placeholder="alexander@mercer.com"
                                    class="border-b border-neutral-300 focus:border-brand-primary bg-transparent py-2 focus:outline-none text-xs text-brand-text placeholder:text-neutral-400 transition-colors"
                                />
                            </div>

                            <!-- Message -->
                            <div class="flex flex-col">
                                <label for="message" class="text-[9px] uppercase tracking-wider text-brand-accent font-semibold mb-1">Message</label>
                                <textarea 
                                    id="message" 
                                    rows="4" 
                                    required 
                                    placeholder="Enter your message here..."
                                    class="border-b border-neutral-300 focus:border-brand-primary bg-transparent py-2 focus:outline-none text-xs text-brand-text resize-none placeholder:text-neutral-400 transition-colors"
                                ></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button type="submit" class="w-full py-4.5 bg-brand-primary text-white text-xs font-semibold uppercase tracking-widest hover:opacity-95 transition-opacity rounded-lg shadow-sm">
                                    Submit Inquiry
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Map Placeholder -->
                    <div class="relative w-full h-64 bg-[#EAEAEA] rounded-2xl flex flex-col items-center justify-center border border-neutral-200 overflow-hidden shadow-inner group">
                        
                        <!-- Schematic grid graphics (luxury vibe) -->
                        <div class="absolute inset-0 opacity-[0.08] pointer-events-none">
                            <div class="w-full h-full" style="background-image: linear-gradient(to right, #000 1px, transparent 1px), linear-gradient(to bottom, #000 1px, transparent 1px); background-size: 20px 20px;"></div>
                        </div>

                        <!-- Central Dot -->
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-3.5 h-3.5 rounded-full bg-brand-primary border-4 border-white flex items-center justify-center shadow-md animate-ping absolute"></div>
                            <div class="w-3.5 h-3.5 rounded-full bg-brand-primary border-4 border-white flex items-center justify-center shadow-md relative z-10"></div>
                            <span class="text-[9px] uppercase tracking-widest text-brand-primary font-bold mt-3.5 bg-white/95 px-3 py-1 rounded-full shadow-sm border border-neutral-200/50">Atelier Milano</span>
                        </div>

                        <!-- Latitude/Longitude -->
                        <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-md border border-neutral-200/50 shadow-sm text-[8px] tracking-widest font-mono text-brand-accent uppercase">
                            LAT: 45.4674° N &bull; LON: 9.1966° E
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</x-layouts.app>
