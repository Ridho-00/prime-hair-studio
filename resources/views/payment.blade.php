<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#1a1a1a] min-h-screen text-gray-300">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#222222] border border-gray-700 p-8 rounded-lg shadow-2xl text-center">
                
                <h3 class="text-2xl font-bold text-white mb-2">Selesaikan Pembayaran</h3>
                <p class="text-gray-500 mb-8">Satu langkah lagi untuk mengamankan jadwalmu.</p>

                <div class="bg-[#111] p-6 rounded border border-gray-700 mb-8 text-left">
                    <div class="flex justify-between border-b border-gray-800 pb-4 mb-4">
                        <span class="text-gray-400">Layanan</span>
                        <span class="text-white font-bold">{{ $appointment->service->name }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-800 pb-4 mb-4">
                        <span class="text-gray-400">Kapster</span>
                        <span class="text-white">{{ $appointment->barber->name }}</span>
                    </div>
                    <div class="flex justify-between items-center mt-6">
                        <span class="text-lg text-gray-400">Total Tagihan</span>
                        <span class="text-3xl font-bold text-orange-500">Rp {{ number_format($appointment->service->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-4">
                    <button id="pay-button" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 shadow-md">
                        BAYAR ONLINE (MIDTRANS)
                    </button>
                    <p class="text-xs text-gray-600 mt-4">Pembayaran aman didukung oleh Midtrans.</p>
                    
                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-gray-600"></div>
                        <span class="flex-shrink-0 mx-4 text-gray-500 text-sm font-semibold">ATAU</span>
                        <div class="flex-grow border-t border-gray-600"></div>
                    </div>

                    <form action="{{ route('booking.pay_on_site', $appointment->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full bg-transparent border-2 border-gray-500 text-gray-300 hover:bg-gray-700 hover:text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            BAYAR DI TEMPAT (CASH)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT MIDTRANS SNAP --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script>
        document.getElementById('pay-button').onclick = function(){
            // Memanggil Snap Pop-up dengan Token dari Backend
            snap.pay('{{ $snapToken }}', {
                // Callback ketika pembayaran SUKSES
                onSuccess: function(result){
                    alert("Pembayaran berhasil! Jadwalmu sudah diamankan.");
                    window.location.href = "{{ route('my-bookings') }}";
                },
                // Callback ketika pelanggan menutup pop-up sebelum bayar
                onPending: function(result){
                    alert("Menunggu pembayaran Anda.");
                },
                // Callback ketika pembayaran GAGAL
                onError: function(result){
                    alert("Pembayaran gagal. Silakan coba lagi.");
                }
            });
        };
    </script>
</x-app-layout>