<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tambah Kapster</h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-3xl mx-auto space-y-8">
            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="flex flex-col gap-3 mb-8">
                    <h2 class="text-2xl font-bold text-[#a5d0b9]">Tambah Kapster</h2>
                    <p class="text-sm text-[#8b938d]">Tambahkan kapster baru dan pilih layanan yang dikuasainya.</p>
                </div>

                <form id="barberForm" action="{{ route('admin.barbers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2">Nama Kapster</label>
                        <input type="text" name="name" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] placeholder:text-[#6b7280] focus:border-[#a5d0b9] focus:outline-none" required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2">Layanan yang Dikuasai</label>

                        <div id="services_grid" class="grid grid-cols-2 gap-3 rounded-3xl border border-[#2D2D2D] bg-[#131313] p-4">
                            @foreach($services as $item)
                                <label class="inline-flex items-center gap-3 rounded-2xl border border-[#2D2D2D] bg-[#1c1b1b]/80 px-4 py-3 text-[#e5e2e1] hover:border-[#a5d0b9] cursor-pointer transition">
                                    <input type="checkbox" name="specialist[]" value="{{ $item->name }}" class="h-5 w-5 rounded border-[#2D2D2D] bg-[#131313] text-[#a5d0b9] focus:ring-[#a5d0b9]">
                                    <span>{{ $item->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="mt-3 rounded-3xl border border-[#2D2D2D] bg-[#131313] p-4">
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr] mb-4">
                                <input type="text" id="new_service_name" placeholder="Nama Layanan (Cth: Hair Wash)" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b] px-4 py-3 text-sm text-[#e5e2e1] placeholder:text-[#6b7280] focus:border-[#a5d0b9] focus:outline-none">
                                <input type="number" id="new_service_price" placeholder="Harga (Rp)" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b] px-4 py-3 text-sm text-[#e5e2e1] placeholder:text-[#6b7280] focus:border-[#a5d0b9] focus:outline-none">
                                <input type="number" step="0.5" id="new_service_duration" placeholder="Durasi (Jam)" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b] px-4 py-3 text-sm text-[#e5e2e1] placeholder:text-[#6b7280] focus:border-[#a5d0b9] focus:outline-none">
                            </div>
                            <button type="button" id="btn_quick_add" class="w-full rounded-3xl bg-[#1b4332] px-4 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">
                                + Simpan Layanan Baru
                            </button>
                            <p id="new_service_loading" class="text-xs text-[#8b938d] mt-2 hidden text-center">Menyimpan ke database...</p>
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <label class="block text-[#c1c8c2] mb-2">Foto Profil</label>
                        <input type="file" name="photo" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] file:mr-4 file:py-2 file:px-4 file:rounded-3xl file:border-0 file:bg-[#1b4332] file:text-[#d4f1d7] hover:file:bg-[#264b36]" />
                    </div>

                    <button type="submit" class="w-full rounded-3xl bg-[#1b4332] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#d4f1d7] transition hover:bg-[#264b36]">
                        Simpan Kapster
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('btn_quick_add').addEventListener('click', async function () {
            // Ambil ketiga nilai dari input box
            let name = document.getElementById('new_service_name').value.trim();
            let price = document.getElementById('new_service_price').value;
            let duration = document.getElementById('new_service_duration').value;

            // Validasi: Kalau ada yang kosong, tolak
            if (!name || !price || !duration) {
                alert('Harap isi Nama Layanan, Harga, dan Durasi (Jam) terlebih dahulu!');
                return;
            }

            let loading = document.getElementById('new_service_loading');
            loading.classList.remove('hidden');
            this.disabled = true;

            try {
                let response = await fetch("{{ route('admin.services.quick-add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ 
                        name: name, 
                        price: price, 
                        duration: duration 
                    })
                });

                let data = await response.json();

                if (data.success) {
                    // Buat checkbox baru
                    let newCheckbox = `
                        <label class="inline-flex items-center text-gray-400 hover:text-white cursor-pointer">
                            <input type="checkbox" name="specialist[]" value="${data.service.name}" checked class="rounded bg-gray-800 border-gray-600 text-blue-600 focus:ring-blue-500 w-5 h-5">
                            <span class="ml-3">${data.service.name}</span>
                        </label>
                    `;
                    
                    // Suntikkan ke layar
                    document.getElementById('services_grid').insertAdjacentHTML('beforeend', newCheckbox);
                    
                    // Kosongkan kolom agar siap dipakai lagi
                    document.getElementById('new_service_name').value = '';
                    document.getElementById('new_service_price').value = '';
                    document.getElementById('new_service_duration').value = '';
                } else {
                    alert('Terjadi kesalahan saat menyimpan data.');
                }
            } catch (error) {
                alert('Gagal terhubung ke server. Pastikan format isian benar.');
            } finally {
                loading.classList.add('hidden');
                this.disabled = false;
            }
        });

        // Mencegah tombol enter mengirimkan form utama secara prematur
        document.getElementById('barberForm').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    </script>
</x-app-layout>