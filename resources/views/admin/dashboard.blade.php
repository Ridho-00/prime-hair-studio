<x-app-layout>
    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <div>
            <header class="sticky top-0 z-50 w-full border-b border-[#2D2D2D] bg-[#121212] px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between font-manrope">
                <div class="flex items-center gap-4">
                    <button class="md:hidden text-[#c1c8c2] hover:bg-[#1f1f1f] p-2 rounded-lg transition duration-150">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>

            </header>

            <main class="p-6 max-w-7xl mx-auto space-y-8">
                <div class="flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-[#a5d0b9]">Ringkasan Hari Ini</h2>
                    <p class="text-sm text-[#c1c8c2]">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }} — Performa operasional yang stabil.</p>
                </div>

                <section class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f2115]/20 backdrop-blur-xl">
                        <div class="flex justify-between items-start mb-4">
                            <span class="p-2 rounded-2xl bg-[#1b4332] text-[#d4f1d7]">
                                <span class="material-symbols-outlined">payments</span>
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#d4af37]">+12.5%</span>
                        </div>
                        <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Pendapatan Harian</p>
                        <h3 class="text-3xl font-semibold text-[#e5e2e1]">Rp {{ number_format($stats['total'] * 25000, 0, ',', '.') }}</h3>
                    </div>
                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                        <div class="flex justify-between items-start mb-4">
                            <span class="p-2 rounded-2xl bg-[#af8d11]/20 text-[#e9c349]">
                                <span class="material-symbols-outlined">calendar_today</span>
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#a5d0b9]">{{ $appointments->count() }} Janji</span>
                        </div>
                        <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Janji Temu Hari Ini</p>
                        <h3 class="text-3xl font-semibold text-[#e5e2e1]">{{ $appointments->count() }} Sesi</h3>
                    </div>
                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                        <div class="flex justify-between items-start mb-4">
                            <span class="p-2 rounded-2xl bg-[#3c3c3c] text-[#c8c6c6]">
                                <span class="material-symbols-outlined">person_add</span>
                            </span>
                        </div>
                        <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Pelanggan Baru</p>
                        <h3 class="text-3xl font-semibold text-[#e5e2e1]">{{ collect($appointments)->where('status','pending')->count() }} Orang</h3>
                    </div>
                    <div class="hidden lg:flex rounded-3xl border border-[#2D2D2D] bg-[#1b4332]/20 p-6 shadow-xl shadow-[#122b1d]/30 flex-col justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full border border-[#e9c349] bg-zinc-900 flex items-center justify-center text-[#e9c349] font-bold">{{ strtoupper(substr($appointments->first()?->barber->name ?? 'NA', 0, 2)) }}</div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-[#e9c349]">{{ $appointments->first()?->barber->name ?? 'Master Kapster' }}</p>
                                <p class="text-[10px] text-[#e5e2e1]/80">Master Stylist</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <p class="text-[10px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Performa</p>
                            <div class="flex items-center gap-1 text-[#e9c349]">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-sm">star_half</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="text-base font-semibold uppercase tracking-[0.3em] text-[#e5e2e1]">Tren Pendapatan Mingguan</h3>
                            </div>
                        </div>
                        <div class="h-64 flex items-end justify-between gap-4 px-2">
                            @foreach(['40%','65%','55%','85%','70%','95%','50%'] as $height)
                                <div class="flex flex-col items-center gap-2 w-full">
                                    <div class="w-full rounded-t-2xl bg-[#a5d0b9]/20 hover:bg-[#a5d0b9] transition-colors duration-300" style="height: {{ $height }};"></div>
                                    <span class="text-[10px] uppercase text-[#8b938d] font-semibold">{{ strtoupper(substr(['Sen','Sel','Rab','Kam','Jum','Sab','Min'][$loop->index],0,3)) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                        <h3 class="text-base font-semibold uppercase tracking-[0.3em] text-[#e5e2e1] mb-6">Performa Barber</h3>
                        @php
                            $topBarbers = collect($appointments)->pluck('barber')->unique('id')->take(3);
                        @endphp
                        <div class="space-y-4">
                            @forelse($topBarbers as $barber)
                                @php
                                    $barberSessionCount = collect($appointments)->filter(fn($item) => optional($item->barber)->id === $barber->id)->count();
                                @endphp
                                <div class="flex items-center justify-between p-3 bg-[#131313] rounded-3xl border border-[#414844]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center text-[#e9c349] font-bold">{{ strtoupper(substr($barber->name, 0, 2)) }}</div>
                                        <div>
                                            <p class="text-sm font-semibold text-[#e5e2e1]">{{ $barber->name }}</p>
                                            <p class="text-[11px] uppercase text-[#8b938d]">{{ $barberSessionCount }} Sesi</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-[#a5d0b9]">Rp {{ number_format($barberSessionCount * 150000, 0, ',', '.') }}</p>
                                        <div class="flex items-center gap-1 text-[#e9c349] text-[10px]">
                                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                            <span>4.8</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-4 rounded-3xl bg-[#131313] text-[#8b938d]">Tidak ada data barber.</div>
                            @endforelse
                        </div>
                        <button class="w-full mt-6 rounded-2xl border border-[#e9c349] text-[#e9c349] py-3 text-xs font-semibold uppercase tracking-[0.3em] hover:bg-[#e9c349]/10 transition">
                            Lihat Laporan Lengkap
                        </button>
                    </div>
                </section>

                <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 overflow-hidden shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                    <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-[#2D2D2D] p-6 gap-4">
                        <div class="flex items-center gap-4">
                            <h3 class="text-base font-semibold uppercase tracking-[0.3em] text-[#e5e2e1]">
                                Antrean: {{ \Carbon\Carbon::parse($filterDate)->locale('id')->translatedFormat('d M Y') }}
                            </h3>
                            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                                <input type="date" name="date" value="{{ $filterDate }}" onchange="this.form.submit()" class="text-[10px] bg-[#131313] border border-[#414844] text-[#8b938d] rounded py-1.5 px-3 focus:ring-[#e9c349] focus:border-[#e9c349] cursor-pointer" style="color-scheme: dark;">
                            </form>
                        </div>
                        <button class="text-[#e9c349] flex items-center gap-2 uppercase tracking-[0.3em] text-[11px] font-semibold">
                            <span class="material-symbols-outlined text-sm">add</span>
                            Tambah Manual
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-[#1b4332] text-[#e5e2e1]">
                                <tr class="uppercase tracking-[0.3em] text-[10px] font-semibold">
                                    <th class="px-6 py-4">Waktu</th>
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Layanan</th>
                                    <th class="px-6 py-4">Barber</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#2D2D2D]">
                                @forelse($appointments as $appt)
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="px-6 py-4 text-[#e9c349] font-semibold">{{ \Carbon\Carbon::parse($appt->booking_time)->format('H:i') }}</td>
                                        <td class="px-6 py-4 text-[#e5e2e1] font-semibold">{{ $appt->user->name }}</td>
                                        <td class="px-6 py-4 text-[#c1c8c2]">{{ $appt->service->name }}</td>
                                        <td class="px-6 py-4 text-[#c1c8c2]">{{ $appt->barber->name }}</td>
                                        <td class="px-6 py-4">
                                            @if($appt->status == 'pending')
                                                <span class="px-3 py-1 bg-[#ffeb99] text-[#5c4300] text-[10px] font-bold rounded-full uppercase">Pending</span>
                                            @elseif($appt->status == 'confirmed')
                                                <span class="px-3 py-1 bg-[#bae6fd] text-[#075985] text-[10px] font-bold rounded-full uppercase">Confirmed</span>
                                            @elseif($appt->status == 'completed')
                                                <span class="px-3 py-1 bg-[#bbf7d0] text-[#166534] text-[10px] font-bold rounded-full uppercase">Selesai</span>
                                            @else
                                                <span class="px-3 py-1 bg-[#fecaca] text-[#7f1d1d] text-[10px] font-bold rounded-full uppercase">Batal</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('booking.show', $appt->id) }}" class="text-[#a5d0b9] text-[11px] font-bold uppercase">Detail</a>
                                                <form method="POST" action="{{ route('admin.appointments.updateStatus', $appt->id) }}" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" onchange="this.form.submit()" class="text-[10px] bg-[#131313] border border-[#414844] text-[#e5e2e1] rounded py-1 px-2 focus:ring-[#a5d0b9] focus:border-[#a5d0b9] cursor-pointer">
                                                        <option value="pending" {{ $appt->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="confirmed" {{ $appt->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                        <option value="completed" {{ $appt->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="cancelled" {{ $appt->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-[#8b938d]">Tidak ada antrean untuk tanggal dan status ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>

        <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 pb-4 pt-2 bg-[#1E1E1E] border-t border-[#2D2D2D] shadow-2xl">
            <a class="flex flex-col items-center justify-center text-[#a5d0b9] bg-[#a5d0b9]/10 rounded-xl px-3 py-1 text-[10px] font-semibold uppercase tracking-tighter" href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex flex-col items-center justify-center text-[#9ca3af] hover:text-[#a5d0b9] rounded-xl px-3 py-1 text-[10px] font-semibold uppercase tracking-tighter" href="#">
                <span class="material-symbols-outlined">calendar_today</span>
                <span>Janji Temu</span>
            </a>
            <a class="flex flex-col items-center justify-center text-[#9ca3af] hover:text-[#a5d0b9] rounded-xl px-3 py-1 text-[10px] font-semibold uppercase tracking-tighter" href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span>Analitik</span>
            </a>
            <a class="flex flex-col items-center justify-center text-[#9ca3af] hover:text-[#a5d0b9] rounded-xl px-3 py-1 text-[10px] font-semibold uppercase tracking-tighter" href="#">
                <span class="material-symbols-outlined">badge</span>
                <span>Absensi</span>
            </a>
            <a class="flex flex-col items-center justify-center text-[#9ca3af] hover:text-[#a5d0b9] rounded-xl px-3 py-1 text-[10px] font-semibold uppercase tracking-tighter" href="#">
                <span class="material-symbols-outlined">settings</span>
                <span>Pengaturan</span>
            </a>
        </nav>
    </div>
</x-app-layout>