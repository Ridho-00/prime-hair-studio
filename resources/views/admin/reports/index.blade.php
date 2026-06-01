<x-app-layout>
    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24 font-manrope">
        
        <header class="sticky top-0 z-50 w-full bg-[#131313] px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                <div>
                    <h1 class="text-xs font-bold text-[#a5d0b9] uppercase tracking-widest leading-tight">BARBERSTUDIO</h1>
                    <h2 class="text-xs font-bold text-[#a5d0b9] uppercase tracking-widest leading-tight">ADMIN</h2>
                </div>
            </div>
            <button class="text-[#c1c8c2] hover:text-white transition">
                <span class="material-symbols-outlined">notifications</span>
            </button>
        </header>

        <main class="px-6 py-4 max-w-lg mx-auto md:max-w-4xl space-y-6">
            
            <!-- Header -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-1">Laporan Analitik</h2>
                <p class="text-[13px] text-[#8b938d]">Ikhtisar performa bisnis periode ini</p>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Total Pendapatan -->
                <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[10px] font-semibold tracking-widest text-[#8b938d] uppercase">Total Pendapatan</span>
                        <span class="material-symbols-outlined text-[#e9c349] text-xl">payments</span>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-2">Rp {{ number_format($revenueThisMonth / 1000000, 1, '.', '') }}M</h3>
                    <div class="flex items-center gap-1 text-[11px] {{ $revenueDiffPercent >= 0 ? 'text-[#a5d0b9]' : 'text-red-400' }}">
                        <span class="material-symbols-outlined text-[14px]">{{ $revenueDiffPercent >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        <span>{{ $revenueDiffPercent >= 0 ? '+' : '' }}{{ number_format($revenueDiffPercent, 1) }}% dari bulan lalu</span>
                    </div>
                </div>

                <!-- Janji Temu -->
                <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[10px] font-semibold tracking-widest text-[#8b938d] uppercase">Janji Temu</span>
                        <span class="material-symbols-outlined text-[#e9c349] text-xl">calendar_today</span>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-2">{{ $appointmentsThisMonth }}</h3>
                    <div class="flex items-center gap-1 text-[11px] {{ $appointmentsDiffPercent >= 0 ? 'text-[#a5d0b9]' : 'text-red-400' }}">
                        <span class="material-symbols-outlined text-[14px]">{{ $appointmentsDiffPercent >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        <span>{{ $appointmentsDiffPercent >= 0 ? '+' : '' }}{{ number_format($appointmentsDiffPercent, 1) }}% dari bulan lalu</span>
                    </div>
                </div>

                <!-- Kepuasan Pelanggan -->
                <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[10px] font-semibold tracking-widest text-[#8b938d] uppercase">Kepuasan Pelanggan</span>
                        <span class="material-symbols-outlined text-[#e9c349] text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($avgRating, 1) }}/5</h3>
                    <div class="flex items-center gap-1 text-[11px] text-[#c1c8c2]">
                        <span class="material-symbols-outlined text-[14px]">history</span>
                        <span>Stabil ({{ $totalReviews }}+ ulasan)</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Trend Pendapatan Chart -->
                <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                    <div class="flex justify-between items-start mb-6">
                        <h3 class="text-lg font-bold text-white leading-tight">Trend<br>Pendapatan</h3>
                        <div class="bg-[#2D2D2D] text-[11px] text-[#c1c8c2] px-3 py-1.5 rounded flex items-center gap-1 cursor-pointer">
                            6 Bulan Terakhir <span class="material-symbols-outlined text-[14px]">expand_more</span>
                        </div>
                    </div>
                    
                    <div class="h-40 flex items-end justify-between gap-2 px-1">
                        @php
                            $maxVal = count($trendData) > 0 ? max($trendData) : 1;
                            if($maxVal == 0) $maxVal = 1;
                        @endphp
                        @foreach($trendData as $index => $val)
                            @php
                                $heightPct = ($val / $maxVal) * 100;
                                $isCurrentMonth = $index == count($trendData) - 1;
                                // In the design, March is highlighted, let's just highlight the highest or the current
                                $isHighest = $val == max($trendData);
                            @endphp
                            <div class="flex flex-col items-center gap-3 w-full">
                                <div class="w-full rounded-t-sm {{ $isHighest ? 'bg-[#a5d0b9]' : 'bg-[#1b4332]' }} transition-all duration-500" style="height: {{ $heightPct }}%;"></div>
                                <span class="text-[9px] font-bold {{ $isHighest ? 'text-white' : 'text-[#8b938d]' }}">{{ $trendLabels[$index] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Jam Sibuk -->
                <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                    <h3 class="text-lg font-bold text-white mb-5">Jam Sibuk</h3>
                    
                    <div class="space-y-4">
                        <!-- Pagi -->
                        <div>
                            <div class="flex justify-between text-[11px] text-[#e5e2e1] mb-2">
                                <span>09:00 - 12:00</span>
                                <span>{{ $morningPct }}%</span>
                            </div>
                            <div class="w-full bg-[#2D2D2D] rounded-full h-1.5">
                                <div class="bg-[#a5d0b9] h-1.5 rounded-full" style="width: {{ $morningPct }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Siang -->
                        <div>
                            <div class="flex justify-between text-[11px] mb-2">
                                <span class="text-[#e5e2e1]">13:00 - 17:00</span>
                                <span class="text-[#e9c349] font-bold">{{ $afternoonPct }}%</span>
                            </div>
                            <div class="w-full bg-[#2D2D2D] rounded-full h-1.5">
                                <div class="bg-[#e9c349] h-1.5 rounded-full" style="width: {{ $afternoonPct }}%"></div>
                            </div>
                        </div>

                        <!-- Malam -->
                        <div>
                            <div class="flex justify-between text-[11px] text-[#e5e2e1] mb-2">
                                <span>18:00 - 21:00</span>
                                <span>{{ $eveningPct }}%</span>
                            </div>
                            <div class="w-full bg-[#2D2D2D] rounded-full h-1.5">
                                <div class="bg-[#a5d0b9] h-1.5 rounded-full" style="width: {{ $eveningPct }}%"></div>
                            </div>
                        </div>
                    </div>

                    @php
                        $busiestShift = '';
                        $busiestTime = '';
                        $maxPct = max($morningPct, $afternoonPct, $eveningPct);
                        if($maxPct == $morningPct) { $busiestShift = 'pagi'; $busiestTime = '09:00 - 12:00'; }
                        elseif($maxPct == $afternoonPct) { $busiestShift = 'sore'; $busiestTime = '13:00 - 17:00'; }
                        else { $busiestShift = 'malam'; $busiestTime = '18:00 - 21:00'; }
                    @endphp

                    <div class="mt-6 p-3 rounded-lg border border-[#1b4332] bg-[#122b1d]/40 text-[11px] text-[#a5d0b9]">
                        Saran: Tambahkan 1 barber ekstra pada shift {{ $busiestShift }} ({{ $busiestTime }}).
                    </div>
                </div>
            </div>

            <!-- Layanan Terpopuler -->
            <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                <h3 class="text-lg font-bold text-white mb-5">Layanan Terpopuler</h3>
                
                <div class="space-y-3">
                    @foreach($topServices as $service)
                        <div class="flex items-center justify-between p-3 rounded-xl border border-[#2D2D2D] bg-[#131313]">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-[#2D2D2D] flex items-center justify-center text-[#c1c8c2]">
                                    <span class="material-symbols-outlined text-[20px]">{{ $loop->index == 0 ? 'content_cut' : ($loop->index == 1 ? 'face' : 'cleaning_services') }}</span>
                                </div>
                                <div>
                                    <h4 class="text-[13px] font-semibold text-white">{{ $service->name }}</h4>
                                    <p class="text-[10px] text-[#8b938d]">{{ $service->total_used }} Pesanan</p>
                                </div>
                            </div>
                            <div class="text-[13px] font-bold text-[#e9c349]">
                                Rp {{ number_format($service->total_revenue / 1000000, 1, '.', '') }}M
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Barber Berprestasi -->
            <div class="rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b] p-5">
                <h3 class="text-lg font-bold text-white mb-5">Barber Berprestasi</h3>
                
                <div class="space-y-4">
                    @foreach($topBarbers as $barber)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                @if($barber->photo)
                                    <img src="{{ asset('images/barbers/' . $barber->photo) }}" alt="{{ $barber->name }}" class="w-12 h-12 rounded-xl object-cover border border-[#2D2D2D]">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-zinc-800 border border-[#2D2D2D] flex items-center justify-center text-white font-bold text-lg">
                                        {{ strtoupper(substr($barber->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-[13px] font-bold text-white">{{ $barber->name }}</h4>
                                    <p class="text-[10px] text-[#c1c8c2]">{{ $barber->total_jobs }} Sesi • {{ number_format($barber->avg_rating, 1) }} Rating</p>
                                </div>
                            </div>
                            <div>
                                @if($loop->index == 0)
                                    <span class="border border-[#e9c349]/50 text-[#e9c349] text-[9px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">MVP</span>
                                @else
                                    <span class="text-[10px] font-bold text-[#c1c8c2] uppercase tracking-wider">#{{ $loop->index + 1 }} RANK</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </main>
    </div>
</x-app-layout>