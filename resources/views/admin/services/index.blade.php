<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Layanan') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-7xl mx-auto space-y-8">
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 p-4 text-[#d8f3dc] shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-red-500/10 p-4 text-[#ffb4ab] shadow-xl shadow-[#260f0f]/20">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-[#a5d0b9]">Daftar Layanan & Harga</h3>
                        <p class="text-sm text-[#8b938d]">Kelola layanan salon dan titik harga di sini.</p>
                    </div>
                    <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center rounded-3xl bg-[#1b4332] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">
                        + Tambah Layanan
                    </a>
                </div>

                <div class="overflow-x-auto rounded-3xl border border-[#2D2D2D]">
                    <table class="w-full text-left text-sm text-[#c1c8c2] border-collapse">
                        <thead class="bg-[#121212] text-[#e5e2e1] border-b border-[#2D2D2D]">
                            <tr>
                                <th class="px-6 py-4">Nama Layanan</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Durasi</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                                <tr class="border-b border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <td class="px-6 py-4 font-semibold text-[#e5e2e1]">{{ $service->name }}</td>
                                    <td class="px-6 py-4 text-[#f9a826] font-semibold">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-[#c1c8c2]">{{ $service->duration }} Menit</td>
                                    <td class="px-6 py-4 text-[#8b938d]">{{ $service->description ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center gap-2 items-center h-full">
                                            <a href="{{ route('admin.services.edit', $service->id) }}" class="rounded-2xl bg-[#a5d0b9]/10 px-3 py-1.5 text-xs font-semibold text-[#a5d0b9] transition hover:bg-[#a5d0b9]/20">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-2xl bg-[#a11f1f]/90 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#b12626]/90">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-[#8b938d] italic">
                                        Belum ada data layanan.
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