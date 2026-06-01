<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#e5e2e1] leading-tight">
            <a href="{{ url()->previous() }}" class="text-[#8b938d] hover:text-[#e5e2e1] mr-2">⬅ Kembali</a> | 
            {{ __('Detail Pesanan') }} #PRIME-{{ $appointment->id }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-2xl mx-auto space-y-6">
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 text-[#d8f3dc] p-4 mb-6 text-center text-sm font-bold shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-8 shadow-xl shadow-[#0f1d2a]/20">
                <div class="text-center mb-8 border-b border-[#2D2D2D] pb-6">
                    <h2 class="text-2xl font-bold text-[#a5d0b9] tracking-widest">PRIME HAIR STUDIO</h2>
                    <p class="text-sm text-[#8b938d]">Invoice / Detail Booking</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-xs text-[#8b938d] uppercase mb-1">Pelanggan</p>
                        <p class="text-lg font-bold text-[#e5e2e1]">{{ $appointment->user->name }}</p>
                        <p class="text-sm text-[#c1c8c2]">{{ $appointment->user->phone_number }}</p>
                    </div>
                    
                    <div class="text-right">
                        <p class="text-xs text-[#8b938d] uppercase mb-1">Metode & Status</p>
                        <div class="mb-3">
                            @if($appointment->payment_method == 'online')
                                <span class="text-sm font-bold text-blue-400">💳 Transfer Online</span>
                            @elseif($appointment->payment_method == 'cash')
                                <span class="text-sm font-bold text-orange-400">💵 Bayar di Tempat</span>
                            @else
                                <span class="text-sm font-bold text-[#8b938d]">⏳ Menunggu Pilihan...</span>
                            @endif
                        </div>

                        @if($appointment->status == 'confirmed')
                            <span class="inline-block px-3 py-1 bg-blue-900/40 text-blue-400 rounded border border-blue-700 font-bold text-xs">CONFIRMED (Dikonfirmasi)</span>
                        @elseif($appointment->status == 'completed')
                            <span class="inline-block px-3 py-1 bg-green-900/40 text-green-400 rounded border border-green-700 font-bold text-xs">SELESAI</span>
                        @elseif($appointment->status == 'cancelled')
                            <span class="inline-block px-3 py-1 bg-red-900/40 text-red-400 rounded border border-red-700 font-bold text-xs">DIBATALKAN</span>
                        @else
                            <span class="inline-block px-3 py-1 bg-yellow-900/40 text-yellow-400 rounded border border-yellow-700 font-bold text-xs">PENDING</span>
                        @endif
                    </div>
                </div>

                <div class="rounded-3xl border border-[#2D2D2D] bg-[#131313] p-6 mb-8">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 border-b border-[#2D2D2D] pb-4 mb-4">
                        <div>
                            <p class="text-[#e5e2e1] font-bold text-lg">{{ $appointment->service->name }}</p>
                            <p class="text-sm text-orange-400">Kapster: {{ $appointment->barber->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[#e5e2e1] font-bold">Rp {{ number_format($appointment->service->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-[#8b938d]">Tanggal & Jam</p>
                            <p class="text-[#c1c8c2]">{{ \Carbon\Carbon::parse($appointment->booking_date)->translatedFormat('d F Y') }} | {{ \Carbon\Carbon::parse($appointment->booking_time)->format('H:i') }} WIB</p>
                        </div>
                        <div class="text-sm text-right">
                            <p class="text-[#8b938d]">Tipe Layanan</p>
                            @if($appointment->booking_type == 'home_service')
                                <p class="text-orange-400 font-bold">🛵 Panggilan ke Rumah</p>
                            @else
                                <p class="text-blue-400 font-bold">🏢 Datang ke Studio</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if($appointment->booking_type == 'home_service')
                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#131313] p-5">
                        <p class="text-xs text-[#8b938d] uppercase mb-1">Alamat Tujuan</p>
                        <p class="text-[#c1c8c2] leading-relaxed">{{ $appointment->address }}</p>
                    </div>
                @endif
            </div>

            @if($appointment->status == 'completed')
                <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-8 shadow-xl shadow-[#0f1d2a]/20">
                    @if($appointment->rating)
                        <div class="text-center">
                            <h3 class="text-sm font-bold text-[#8b938d] uppercase mb-3 border-b border-[#2D2D2D] pb-2">Ulasan Pelanggan</h3>
                            <div class="text-3xl mb-3 text-yellow-400 drop-shadow-md">
                                {{ str_repeat('★', $appointment->rating) }}<span class="text-[#5e5e5e]">{{ str_repeat('★', 5 - $appointment->rating) }}</span>
                            </div>
                            @if($appointment->review_comment)
                                <p class="text-[#c1c8c2] italic bg-[#131313] p-4 rounded-2xl border border-[#2D2D2D]">"{{ $appointment->review_comment }}"</p>
                            @endif
                        </div>
                    @elseif(Auth::user()->is_admin == 0)
                        <h3 class="text-xl font-bold text-[#e5e2e1] mb-6 border-b border-[#2D2D2D] pb-2">Bagaimana pelayanan kami?</h3>
                        <form action="{{ route('booking.review.store', $appointment->id) }}" method="POST">
                            @csrf
                            <div class="mb-5">
                                <style>
                                    .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 0.5rem; }
                                    .star-rating input { display: none; }
                                    .star-rating label { font-size: 2.5rem; color: #414844; cursor: pointer; transition: color 0.2s; line-height: 1; }
                                    .star-rating label:hover,
                                    .star-rating label:hover ~ label { color: #facc15; }
                                    .star-rating input:checked ~ label { color: #facc15; }
                                </style>
                                <label class="block text-sm font-medium text-[#8b938d] mb-2">Pilih Bintang Penilaian</label>
                                <div class="star-rating bg-[#131313] p-4 rounded-3xl border border-[#2D2D2D] shadow-inner w-full">
                                    <input type="radio" id="star5" name="rating" value="5" required />
                                    <label for="star5" title="Sangat Puas!">★</label>
                                    
                                    <input type="radio" id="star4" name="rating" value="4" />
                                    <label for="star4" title="Puas">★</label>
                                    
                                    <input type="radio" id="star3" name="rating" value="3" />
                                    <label for="star3" title="Biasa Saja">★</label>
                                    
                                    <input type="radio" id="star2" name="rating" value="2" />
                                    <label for="star2" title="Kurang Puas">★</label>
                                    
                                    <input type="radio" id="star1" name="rating" value="1" />
                                    <label for="star1" title="Sangat Mengecewakan">★</label>
                                </div>
                            </div>
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-[#8b938d] mb-2">Komentar Singkat (Opsional)</label>
                                <textarea name="review_comment" rows="3" placeholder="Tuliskan pengalaman potong rambutmu bersama kapster ini..." class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#c1c8c2] py-3 px-4 focus:border-[#a5d0b9] focus:ring-[#a5d0b9] shadow-inner"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-3xl bg-[#1b4332] hover:bg-[#264b36] text-[#d4f1d7] font-bold py-3 px-4 transition shadow-lg text-lg">
                                Kirim Ulasan
                            </button>
                        </form>
                    @else
                        <div class="text-center p-6 text-[#8b938d] text-sm border-2 border-dashed border-[#2D2D2D] rounded-3xl bg-[#131313]">
                            Pelanggan belum memberikan ulasan untuk transaksi ini.
                        </div>
                    @endif
                </div>
            @endif
        </main>
    </div>
</x-app-layout>