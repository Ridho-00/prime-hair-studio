<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Hari Libur') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-4xl mx-auto space-y-8">
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 p-4 text-[#d8f3dc] shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-3xl border border-[#2D2D2D] bg-red-900/20 p-4 text-[#f8caca] shadow-xl shadow-[#2a0f0f]/20">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-[#a5d0b9]">📅 Tambah Tanggal Libur</h3>
                    <p class="text-sm text-[#8b938d]">Atur hari libur tambahan tanpa mengganggu jadwal tutup rutin.</p>
                </div>

                <form action="{{ route('admin.holidays.store') }}" method="POST" class="grid gap-4 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-[#c1c8c2] mb-2">Pilih Tanggal</label>
                        <input type="date" name="holiday_date" required min="{{ \Carbon\Carbon::today()->toDateString() }}" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#c1c8c2] mb-2">Keterangan</label>
                        <input type="text" name="description" required placeholder="Contoh: Lebaran" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" />
                    </div>
                    <button type="submit" class="rounded-3xl bg-[#a11f1f]/90 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-[#b12626]/90">
                        Tetapkan Libur
                    </button>
                </form>

                <p class="mt-4 text-sm text-[#8b938d] italic">*Catatan: Toko sudah otomatis diatur tutup setiap hari Jumat, jadi tidak perlu menambahkannya lagi.</p>
            </div>

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-[#a5d0b9]">Daftar Libur Mendatang</h3>
                    <p class="text-sm text-[#8b938d]">Lihat rincian tanggal libur yang sudah ditetapkan.</p>
                </div>

                <div class="overflow-x-auto rounded-3xl border border-[#2D2D2D]">
                    <table class="w-full text-left text-sm text-[#c1c8c2] border-collapse">
                        <thead class="bg-[#121212] text-[#e5e2e1] border-b border-[#2D2D2D]">
                            <tr>
                                <th class="px-6 py-4">Tanggal Libur</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($holidays as $holiday)
                                <tr class="border-b border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <td class="px-6 py-4 font-semibold text-[#e5e2e1]">{{ \Carbon\Carbon::parse($holiday->holiday_date)->translatedFormat('d F Y') }}</td>
                                    <td class="px-6 py-4 text-[#f9a826]">{{ $holiday->description }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('admin.holidays.destroy', $holiday->id) }}" method="POST" onsubmit="return confirm('Buka kembali toko pada tanggal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-2xl bg-[#6b7280]/80 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#4b5563]/90">
                                                Hapus / Buka Toko
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-[#8b938d] italic">
                                        Belum ada jadwal libur tambahan yang diatur.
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