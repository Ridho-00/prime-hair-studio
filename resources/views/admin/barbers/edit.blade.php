<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Kapster</h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-2xl mx-auto space-y-8">
            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="flex flex-col gap-3 mb-8">
                    <h2 class="text-2xl font-bold text-[#a5d0b9]">Edit Kapster</h2>
                    <p class="text-sm text-[#8b938d]">Perbarui data kapster dan layanan spesialisasinya di sini.</p>
                </div>

                <form action="{{ route('admin.barbers.update', $barber->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2">Nama Kapster</label>
                        <input type="text" name="name" value="{{ $barber->name }}" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] placeholder:text-[#6b7280] focus:border-[#a5d0b9] focus:outline-none" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2">Layanan yang Dikuasai</label>
                        @php
                            $selectedSpecialists = $barber->specialist ? explode(', ', $barber->specialist) : [];
                        @endphp
                        <div class="grid grid-cols-2 gap-3 rounded-3xl border border-[#2D2D2D] bg-[#131313] p-4">
                            @forelse($services as $item)
                                <label class="inline-flex items-center gap-3 rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b]/80 px-4 py-3 text-[#e5e2e1] hover:border-[#a5d0b9] cursor-pointer transition">
                                    <input type="checkbox" name="specialist[]" value="{{ $item->name }}" {{ in_array($item->name, $selectedSpecialists) ? 'checked' : '' }} class="h-5 w-5 rounded border-[#2D2D2D] bg-[#131313] text-[#a5d0b9] focus:ring-[#a5d0b9]">
                                    <span>{{ $item->name }}</span>
                                </label>
                            @empty
                                <p class="col-span-2 text-sm text-red-400 italic">Data layanan di database masih kosong.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="block text-[#c1c8c2] mb-2">Foto Profil (Kosongkan jika tidak ingin mengubah)</label>
                        @if($barber->photo)
                            <div class="mb-4">
                                <img src="{{ asset('images/barbers/' . $barber->photo) }}" alt="Foto Lama" class="h-24 w-24 object-cover rounded-3xl border border-[#2D2D2D] shadow-lg">
                            </div>
                        @endif
                        <input type="file" name="photo" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] file:mr-4 file:py-2 file:px-4 file:rounded-2xl file:border-0 file:bg-[#1b4332] file:text-[#d4f1d7] hover:file:bg-[#264b36]" />
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">
                        <a href="{{ route('admin.barbers.index') }}" class="text-[#8b938d] hover:text-[#e5e2e1] underline">Batal</a>
                        <button type="submit" class="rounded-3xl bg-[#1b4332] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">
                            Update Data
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>