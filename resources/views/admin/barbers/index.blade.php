<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Kapster') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-7xl mx-auto space-y-8">
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 p-4 text-[#d8f3dc] shadow-xl shadow-[#0f2611]/20">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-[#a5d0b9]">Daftar Kapster</h3>
                        <p class="text-sm text-[#8b938d]">Kelola kapster dan spesialisasi mereka di sini.</p>
                    </div>
                    <a href="{{ route('admin.barbers.create') }}" class="inline-flex items-center justify-center rounded-3xl bg-[#1b4332] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">
                        + Tambah Kapster
                    </a>
                </div>

                <div class="overflow-x-auto border border-[#2D2D2D] rounded-3xl">
                    <table class="w-full text-left text-sm text-[#c1c8c2] border-collapse">
                        <thead class="bg-[#121212] text-[#e5e2e1] border-b border-[#2D2D2D]">
                            <tr>
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">Nama</th>
                                <th class="px-6 py-4">Spesialisasi</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barbers as $barber)
                                <tr class="border-b border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <td class="px-6 py-4">
                                        @if($barber->photo)
                                            <img src="{{ asset('images/barbers/' . $barber->photo) }}" alt="Foto {{ $barber->name }}" class="h-12 w-12 object-cover rounded-full border border-[#2D2D2D] shadow">
                                        @else
                                            <div class="h-12 w-12 rounded-full bg-[#1c1b1b] flex items-center justify-center text-xs text-[#8b938d] shadow">
                                                No Pic
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-[#e5e2e1]">{{ $barber->name }}</td>
                                    <td class="px-6 py-4 text-[#c1c8c2]">{{ $barber->specialist ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center gap-2 items-center h-full">
                                            <a href="{{ route('admin.barbers.edit', $barber->id) }}" class="rounded-2xl bg-[#a5d0b9]/10 px-3 py-1.5 text-xs font-semibold text-[#a5d0b9] transition hover:bg-[#a5d0b9]/20">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.barbers.destroy', $barber->id) }}" method="POST" onsubmit="return confirm('Yakin ingin memecat kapster ini? Semua jadwalnya akan ikut terhapus!');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-2xl bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-500">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>