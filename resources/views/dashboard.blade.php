<x-app-layout>
    <div class="bg-[#121212] min-h-screen text-[#e5e2e1] pb-20 font-manrope">
        
        <!-- HERO SECTION -->
        <div class="relative w-full h-[60vh] md:h-[70vh] flex flex-col items-center justify-center text-center px-4 overflow-hidden">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80" alt="Barbershop Interior" class="w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-[#121212]/80 to-transparent"></div>
            </div>
            
            <!-- Hero Content -->
            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#1b4332] border border-[#274e3d] text-[#a5d0b9] text-[10px] font-bold tracking-widest uppercase mb-6">
                    <span class="material-symbols-outlined text-[14px]">star</span>
                    <span>Premium Grooming Experience</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter mb-4 leading-tight">
                    More Than A <br class="hidden md:block"><span class="text-[#a5d0b9]">Haircut.</span>
                </h1>
                <p class="text-sm md:text-base text-[#c1c8c2] mb-8 max-w-lg mx-auto font-inter">
                    Selamat datang di markas besar Prime Hair Studio, {{ Auth::user()->name ?? 'Tamu' }}! Tingkatkan rasa percaya dirimu bersama kapster profesional kami.
                </p>
                <a href="{{ route('booking') }}" class="inline-flex items-center justify-center gap-2 bg-[#a5d0b9] hover:bg-white text-[#002114] font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-[0_0_20px_rgba(165,208,185,0.3)] uppercase tracking-widest text-xs">
                    <span>Booking Jadwal Sekarang</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24 mt-8">

            <!-- LAYANAN UNGGULAN -->
            <section>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-[10px] font-bold text-[#8b938d] uppercase tracking-widest mb-1">Our Services</h2>
                        <h3 class="text-2xl font-bold text-white uppercase tracking-tight">Layanan Unggulan</h3>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @forelse($topServices as $service)
                        <div class="bg-[#1c1b1b] border border-[#2D2D2D] rounded-2xl p-6 hover:border-[#a5d0b9]/50 transition-colors group">
                            <div class="w-12 h-12 rounded-xl bg-[#2a2a2a] flex items-center justify-center mb-4 group-hover:bg-[#1b4332] transition-colors text-[#a5d0b9]">
                                <span class="material-symbols-outlined">content_cut</span>
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">{{ $service->name }}</h4>
                            <p class="text-[11px] text-[#8b938d] font-inter mb-4 line-clamp-2">
                                {{ $service->description ?? 'Layanan grooming premium untuk tampilan maksimal Anda.' }}
                            </p>
                            <div class="text-[#e9c349] font-bold font-inter">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-[#8b938d] text-sm">Belum ada layanan tersedia.</p>
                    @endforelse
                </div>
            </section>

            <!-- KAPSTER ANDALAN -->
            <section>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-[10px] font-bold text-[#8b938d] uppercase tracking-widest mb-1">The Experts</h2>
                        <h3 class="text-2xl font-bold text-white uppercase tracking-tight">Meet Our Barbers</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($topBarbers as $barber)
                        <div class="bg-[#1c1b1b] border border-[#2D2D2D] rounded-2xl overflow-hidden flex flex-col">
                            <div class="h-48 bg-[#2a2a2a] relative">
                                @if($barber->photo)
                                    <img src="{{ asset('images/barbers/' . $barber->photo) }}" alt="{{ $barber->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-4xl font-black text-[#131313]">
                                        {{ strtoupper(substr($barber->name, 0, 1)) }}
                                    </div>
                                @endif
                                @if($loop->first)
                                    <div class="absolute top-4 right-4 bg-[#e9c349] text-[#241a00] text-[9px] font-bold px-2 py-1 rounded-full uppercase tracking-widest shadow-lg">
                                        MVP BARBER
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div>
                                    <h4 class="text-xl font-bold text-white mb-1 uppercase tracking-tight">{{ $barber->name }}</h4>
                                    <div class="flex items-center gap-1 text-[#e9c349] text-sm mb-4">
                                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="font-bold">{{ number_format($barber->appointments_avg_rating ?? 5.0, 1) }}</span>
                                        <span class="text-[#8b938d] text-[11px] ml-1">({{ $barber->reviews_count }} ulasan)</span>
                                    </div>
                                </div>
                                <a href="{{ route('booking') }}" class="block w-full text-center py-3 rounded-xl border border-[#2D2D2D] text-[#c1c8c2] text-xs font-bold uppercase tracking-widest hover:bg-[#a5d0b9] hover:text-[#002114] hover:border-[#a5d0b9] transition-all">
                                    Pilih Kapster
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-[#8b938d] text-sm">Belum ada kapster terdaftar.</p>
                    @endforelse
                </div>
            </section>

            <!-- TESTIMONI PELANGGAN -->
            @if($recentReviews->count() > 0)
            <section>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-[10px] font-bold text-[#8b938d] uppercase tracking-widest mb-1">Social Proof</h2>
                        <h3 class="text-2xl font-bold text-white uppercase tracking-tight">Kata Mereka</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($recentReviews as $review)
                        <div class="bg-[#1c1b1b] border border-[#2D2D2D] rounded-2xl p-6 relative">
                            <span class="material-symbols-outlined absolute top-6 right-6 text-4xl text-[#2a2a2a] rotate-180">format_quote</span>
                            <div class="flex items-center gap-1 text-[#e9c349] mb-4">
                                @for($i = 0; $i < 5; $i++)
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                @endfor
                            </div>
                            <p class="text-[#c1c8c2] text-sm font-inter italic mb-6 leading-relaxed relative z-10">
                                "{{ $review->review_comment }}"
                            </p>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#2a2a2a] flex items-center justify-center text-[#8b938d] text-xs font-bold">
                                    {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-white uppercase tracking-wider">{{ $review->user->name ?? 'Anonim' }}</h5>
                                    <p class="text-[10px] text-[#8b938d]">{{ $review->service->name ?? 'Layanan' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- INFO LOKASI -->
            <section class="bg-[#1b4332] border border-[#274e3d] rounded-3xl overflow-hidden shadow-2xl relative">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
                <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 p-8 md:p-12 gap-8 items-center">
                    <div>
                        <h2 class="text-3xl font-black text-white uppercase tracking-tight mb-4">Kunjungi Studio Kami</h2>
                        <p class="text-[#a5d0b9] text-sm font-inter mb-6">Rasakan pengalaman grooming pria sejati dengan suasana studio yang eksklusif dan nyaman.</p>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[#e9c349]">location_on</span>
                                <div>
                                    <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-1">Alamat</h4>
                                    <p class="text-sm text-[#c1c8c2] font-inter">Jl. Sudirman No. 45, Komplek Ruko Grand Boulevard, Jakarta Selatan 12190</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[#e9c349]">schedule</span>
                                <div>
                                    <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-1">Jam Operasional</h4>
                                    <p class="text-sm text-[#c1c8c2] font-inter">Senin - Minggu: 09:00 - 21:00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#121212] rounded-2xl p-6 border border-[#2D2D2D] text-center">
                        <span class="material-symbols-outlined text-5xl text-[#a5d0b9] mb-4">support_agent</span>
                        <h3 class="text-lg font-bold text-white uppercase tracking-tighter mb-2">Punya Pertanyaan?</h3>
                        <p class="text-xs text-[#8b938d] mb-6">Tim admin kami siap membantu Anda menjadwalkan kunjungan.</p>
                        <a href="https://wa.me/{{ $adminPhone }}" target="_blank" class="w-full bg-[#1c1b1b] border border-[#2D2D2D] hover:bg-[#2a2a2a] text-white py-3 rounded-xl text-xs font-bold uppercase tracking-widest transition-colors flex items-center justify-center gap-2">
                            <span>Hubungi via WhatsApp</span>
                            <span class="material-symbols-outlined text-[16px]">chat</span>
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>