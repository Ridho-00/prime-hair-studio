<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Bookings') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-5xl mx-auto space-y-6">
            {{-- Notifikasi Sukses / Gagal --}}
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 text-[#d8f3dc] p-4 mb-6 text-center text-sm font-bold shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-red-900/20 text-[#ffb4ab] p-4 mb-6 text-center text-sm font-bold shadow-xl shadow-[#2a0f0f]/20">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 overflow-hidden shadow-xl shadow-[#0f1d2a]/20">
                <div class="p-8 border-b border-[#2D2D2D] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-[#a5d0b9]">Daftar Antrean</h3>
                    </div>
                    <a href="{{ route('booking') }}" class="inline-flex items-center justify-center rounded-3xl bg-[#1b4332] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36] shadow-lg">
                        + Booking Lagi
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm text-[#c1c8c2]">
                        <thead class="bg-[#131313] text-[#e5e2e1] border-b border-[#2D2D2D]">
                            <tr>
                                <th class="px-6 py-4 font-semibold uppercase tracking-[0.15em]">Tanggal & Jam</th>
                                <th class="px-6 py-4 font-semibold uppercase tracking-[0.15em]">Kapster</th>
                                <th class="px-6 py-4 font-semibold uppercase tracking-[0.15em]">Status</th>
                                <th class="px-6 py-4 font-semibold uppercase tracking-[0.15em] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $appt)
                                <tr class="border-b border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <td class="px-6 py-5">
                                        <div class="font-semibold text-[#e5e2e1]">{{ \Carbon\Carbon::parse($appt->booking_date)->translatedFormat('d M Y') }}</div>
                                        <div class="text-xs text-[#8b938d]">{{ \Carbon\Carbon::parse($appt->booking_time)->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="px-6 py-5 text-[#d4f1d7] uppercase font-semibold">{{ $appt->barber->name }}</td>
                                    <td class="px-6 py-5">
                                        @if($appt->status == 'pending')
                                            <span class="inline-flex items-center rounded-full bg-yellow-900/40 px-3 py-1 text-xs font-bold text-yellow-300 border border-yellow-700">PENDING</span>
                                        @elseif($appt->status == 'confirmed')
                                            <span class="inline-flex items-center rounded-full bg-blue-900/40 px-3 py-1 text-xs font-bold text-blue-300 border border-blue-700">CONFIRMED</span>
                                        @elseif($appt->status == 'cancelled')
                                            <span class="inline-flex items-center rounded-full bg-red-900/40 px-3 py-1 text-xs font-bold text-red-300 border border-red-700">CANCELLED</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-green-900/40 px-3 py-1 text-xs font-bold text-green-300 border border-green-700">SELESAI</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-center space-x-2">
                                        <a href="{{ route('booking.show', $appt->id) }}" class="inline-block rounded-2xl bg-[#1b4332] hover:bg-[#264b36] text-[#d4f1d7] text-xs font-semibold py-1.5 px-3 transition shadow">
                                            Detail
                                        </a>

                                        @if($appt->status == 'pending')
                                            <a href="{{ route('booking.payment', $appt->id) }}" class="inline-block rounded-2xl bg-[#166534] hover:bg-[#1f7a41] text-[#d4f1d7] text-xs font-semibold py-1.5 px-3 transition shadow">
                                                Bayar
                                            </a>
                                        @endif

                                        @if($appt->status != 'completed' && $appt->status != 'cancelled')
                                            <form method="POST" action="{{ route('booking.cancel', $appt->id) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-2xl bg-[#2d2d2d] hover:bg-[#3a3a3a] text-red-400 text-xs font-semibold py-1.5 px-3 transition shadow">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-[#8b938d] italic">
                                        Belum ada riwayat pemesanan. Yuk, <a href="/booking" class="text-[#a5d0b9] font-semibold hover:underline">booking sekarang!</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>