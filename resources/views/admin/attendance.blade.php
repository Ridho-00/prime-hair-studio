<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Absensi Staff') }} - {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-7xl mx-auto space-y-8">
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 p-4 text-[#d8f3dc] shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Hadir</p>
                            <p class="text-3xl font-semibold text-[#e5e2e1]">{{ $hadirCount }}</p>
                        </div>
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#1b4332] text-[#d4f1d7]">
                            <span class="material-symbols-outlined">check_circle</span>
                        </span>
                    </div>
                </div>
                <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Cuti / Izin</p>
                            <p class="text-3xl font-semibold text-[#e5e2e1]">{{ $izinCutiCount }}</p>
                        </div>
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#713f12] text-[#f7d59c]">
                            <span class="material-symbols-outlined">event_busy</span>
                        </span>
                    </div>
                </div>
                <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.3em] text-[#8b938d] mb-2">Sakit</p>
                            <p class="text-3xl font-semibold text-[#e5e2e1]">{{ $sakitCount }}</p>
                        </div>
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#7f1d1d] text-[#fecaca]">
                            <span class="material-symbols-outlined">medical_services</span>
                        </span>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8 space-y-6">
                    <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
                            <div>
                                <h3 class="text-xl font-semibold text-[#e5e2e1]">Input Kehadiran Hari Ini</h3>
                                <p class="text-sm text-[#8b938d]">Kelola status kehadiran setiap barber secara real-time.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @foreach($barbers as $barber)
                                @php
                                    $currentStatus = $attendancesToday[$barber->id]->status ?? 'belum_absen';
                                    $currentKet = $attendancesToday[$barber->id]->keterangan ?? '';
                                @endphp

                                <div class="rounded-3xl border border-[#2D2D2D] bg-[#131313] p-5">
                                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-4">
                                        <div>
                                            <h4 class="text-lg font-semibold text-[#e5e2e1]">{{ $barber->name }}</h4>
                                            <p class="text-sm text-[#8b938d]">
                                                Status Saat Ini:
                                                <span class="font-semibold uppercase text-{{ $currentStatus == 'hadir' ? 'emerald' : ($currentStatus == 'belum_absen' ? 'slate' : 'amber') }}-400">
                                                    {{ str_replace('_', ' ', $currentStatus) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>

                                    <form action="{{ route('admin.attendance.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="barber_id" value="{{ $barber->id }}">

                                        <div class="flex flex-wrap gap-3 mb-4">
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status" value="hadir" class="peer hidden" onchange="toggleKeterangan(this, {{ $barber->id }})" {{ $currentStatus == 'hadir' ? 'checked' : '' }}>
                                                <span class="inline-flex items-center gap-2 rounded-2xl border border-[#2D2D2D] bg-[#161616] px-4 py-2 text-sm text-[#e5e2e1] transition peer-checked:border-emerald-500 peer-checked:bg-[#1b4332] peer-checked:text-[#d4f1d7]">Hadir</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status" value="izin" class="peer hidden" onchange="toggleKeterangan(this, {{ $barber->id }})" {{ $currentStatus == 'izin' ? 'checked' : '' }}>
                                                <span class="inline-flex items-center gap-2 rounded-2xl border border-[#2D2D2D] bg-[#161616] px-4 py-2 text-sm text-[#e5e2e1] transition peer-checked:border-amber-500 peer-checked:bg-[#713f12] peer-checked:text-[#f7d59c]">Izin</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status" value="cuti" class="peer hidden" onchange="toggleKeterangan(this, {{ $barber->id }})" {{ $currentStatus == 'cuti' ? 'checked' : '' }}>
                                                <span class="inline-flex items-center gap-2 rounded-2xl border border-[#2D2D2D] bg-[#161616] px-4 py-2 text-sm text-[#e5e2e1] transition peer-checked:border-amber-500 peer-checked:bg-[#713f12] peer-checked:text-[#f7d59c]">Cuti</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status" value="sakit" class="peer hidden" onchange="toggleKeterangan(this, {{ $barber->id }})" {{ $currentStatus == 'sakit' ? 'checked' : '' }}>
                                                <span class="inline-flex items-center gap-2 rounded-2xl border border-[#2D2D2D] bg-[#161616] px-4 py-2 text-sm text-[#e5e2e1] transition peer-checked:border-red-500 peer-checked:bg-[#7f1d1d] peer-checked:text-[#fecaca]">Sakit</span>
                                            </label>
                                        </div>

                                        <div id="ket-box-{{ $barber->id }}" class="{{ in_array($currentStatus, ['izin', 'cuti', 'sakit']) ? 'block' : 'hidden' }} mb-4">
                                            <input type="text" name="keterangan" value="{{ $currentKet }}" placeholder="Masukkan alasan / keterangan..." class="w-full rounded-2xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-sm text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" />
                                        </div>

                                        <button type="submit" class="rounded-2xl bg-[#1b4332] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">Simpan Status</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-4 rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                    <div class="mb-6 border-b border-[#2D2D2D] pb-4">
                        <h3 class="text-xl font-semibold text-[#e5e2e1]">Riwayat Keterangan</h3>
                        <p class="text-sm text-[#8b938d]">Catatan terbaru absensi status izin, cuti, dan sakit.</p>
                    </div>

                    <div class="space-y-4">
                        @forelse($history as $record)
                            <div class="rounded-3xl border border-[#2D2D2D] bg-[#131313] p-4">
                                <div class="flex items-center justify-between gap-4 mb-2">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.3em] text-{{ $record->status == 'sakit' ? 'red' : 'amber' }}-400">{{ strtoupper($record->status) }}</span>
                                    <span class="text-xs text-[#8b938d]">{{ \Carbon\Carbon::parse($record->date)->format('d M') }}</span>
                                </div>
                                <p class="text-sm font-semibold text-[#e5e2e1]">{{ $record->barber->name }}</p>
                                <p class="text-sm text-[#8b938d] italic">&ldquo;{{ $record->keterangan ?? 'Tanpa keterangan' }}&rdquo;</p>
                            </div>
                        @empty
                            <div class="rounded-3xl border border-[#2D2D2D] bg-[#131313] p-4 text-[#8b938d]">
                                Belum ada riwayat cuti/izin/sakit.
                            </div>
                        @endforelse
                    </div>
                </aside>
            </div>
        </main>
    </div>

    <script>
        function toggleKeterangan(radio, barberId) {
            const ketBox = document.getElementById('ket-box-' + barberId);
            if (radio.value === 'hadir') {
                ketBox.classList.add('hidden');
                ketBox.classList.remove('block');
            } else {
                ketBox.classList.remove('hidden');
                ketBox.classList.add('block');
            }
        }
    </script>
</x-app-layout>