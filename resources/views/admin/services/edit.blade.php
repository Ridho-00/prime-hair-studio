<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Layanan</h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <main class="p-6 max-w-2xl mx-auto space-y-8">
            <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-[#a5d0b9]">Edit Layanan</h2>
                    <p class="text-sm text-[#8b938d]">Perbarui detail layanan sesuai kebutuhan.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-3xl border border-red-900/50 bg-red-900/20 p-4 text-[#ffb4ab]">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2 font-semibold">Nama Layanan</label>
                        <input type="text" name="name" value="{{ $service->name }}" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" required>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 mb-6">
                        <div>
                            <label class="block text-[#c1c8c2] mb-2 font-semibold">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ $service->price }}" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" required>
                        </div>
                        <div>
                            <label class="block text-[#c1c8c2] mb-2 font-semibold">Durasi (Menit)</label>
                            <input type="number" name="duration" value="{{ $service->duration }}" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-[#c1c8c2] mb-2 font-semibold">Deskripsi Layanan (Opsional)</label>
                        <textarea name="description" rows="3" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none">{{ $service->description }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label for="is_transfer_enabled" class="block text-sm font-semibold text-[#c1c8c2]">Opsi Pembayaran Transfer/Online</label>
                        <select name="is_transfer_enabled" id="is_transfer_enabled" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" onchange="toggleReasonField()">
                            <option value="1" {{ $service->is_transfer_enabled ? 'selected' : '' }}>Aktif (Pelanggan bisa bayar online)</option>
                            <option value="0" {{ !$service->is_transfer_enabled ? 'selected' : '' }}>Nonaktif (Hanya menerima Cash di tempat)</option>
                        </select>
                    </div>

                    <div class="mb-8" id="reason_field" style="display: {{ $service->is_transfer_enabled ? 'none' : 'block' }};">
                        <label for="transfer_disabled_reason" class="block text-sm font-semibold text-[#c1c8c2]">Alasan Transfer Dinonaktifkan</label>
                        <input type="text" name="transfer_disabled_reason" id="transfer_disabled_reason" value="{{ $service->transfer_disabled_reason }}" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] px-4 py-3 text-[#e5e2e1] focus:border-[#a5d0b9] focus:outline-none" placeholder="Contoh: Harga dapat berubah menyesuaikan ketebalan rambut">
                    </div>

                    <script>
                        function toggleReasonField() {
                            var selectBox = document.getElementById("is_transfer_enabled");
                            var reasonField = document.getElementById("reason_field");
                            
                            if (selectBox.value === "0") {
                                reasonField.style.display = "block";
                            } else {
                                reasonField.style.display = "none";
                                document.getElementById("transfer_disabled_reason").value = "";
                            }
                        }
                    </script>

                    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">
                        <a href="{{ route('admin.services.index') }}" class="text-[#8b938d] hover:text-[#e5e2e1] underline">Batal</a>
                        <button type="submit" class="rounded-3xl bg-[#a57f0a]/10 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#e5e2e1] transition hover:bg-[#a57f0a]/20">
                            Update Layanan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>