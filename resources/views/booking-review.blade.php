<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Review Your Booking') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#1a1a1a] min-h-screen text-gray-300">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <h2 class="text-center text-3xl font-bold text-white mb-10">Book Your Barber</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 border border-gray-700 rounded-lg overflow-hidden bg-[#222222] shadow-2xl">
                
                {{-- KOLOM KIRI: INFO BOOKING --}}
                <div class="p-8 border-b md:border-b-0 md:border-r border-gray-700">
                    <h3 class="text-orange-500 font-bold text-xl mb-6 tracking-wide">REVIEW BOOKING</h3>
                    
                    <div class="mb-6">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Service & Barber</p>
                        <div class="flex justify-between items-center">
                            <p class="text-white font-bold text-lg">{{ strtoupper($barber->name) }}</p>
                            <span class="bg-blue-900 border border-blue-500 text-blue-300 text-[10px] px-2 py-1 rounded font-bold uppercase">
                                {{ $service->name }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-6 border-b border-gray-700 pb-6 border-dashed">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Tipe Layanan & Lokasi</p>
                        @if(isset($draft['booking_type']) && $draft['booking_type'] == 'home_service')
                            <p class="text-white font-bold text-lg mb-1">🛵 Panggilan ke Rumah</p>
                            <p class="text-gray-400 text-sm leading-relaxed">{{ $draft['address'] }}</p>
                        @else
                            <p class="text-white font-bold text-lg mb-1">🏢 Datang ke Studio</p>
                            <p class="text-gray-400 text-sm leading-relaxed">Prime Hair Studio Pontianak</p>
                        @endif
                    </div>

                    <div class="flex justify-between mb-6">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Time Slot</p>
                            <p class="text-white font-bold text-2xl">{{ \Carbon\Carbon::parse($draft['booking_time'])->format('H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Duration</p>
                            @php
                                $hours = floor($service->duration / 60);
                                $minutes = $service->duration % 60;
                                $durationText = '';
                                if($hours > 0) $durationText .= $hours . ' Jam ';
                                if($minutes > 0) $durationText .= $minutes . ' Mnt';
                            @endphp
                            <p class="text-white font-bold text-xl">± {{ trim($durationText) }}</p>
                        </div>
                    </div>

                    <div class="bg-[#1a1a1a] border border-gray-700 p-3 rounded text-center mb-6">
                        <p class="text-sm text-green-700 font-semibold">
                            Est. Finish Time: <span class="text-green-500">{{ \Carbon\Carbon::parse($draft['booking_time'])->addMinutes($service->duration)->format('H:i') }}</span>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Appointment Date:</p>
                        <p class="text-white font-bold text-lg">{{ \Carbon\Carbon::parse($draft['booking_date'])->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>

                {{-- KOLOM KANAN: PERSONAL INFO & ACTION --}}
                <div class="p-8">
                    <h3 class="text-orange-500 font-bold text-xl mb-6 tracking-wide">Personal Info</h3>

                    @guest
                        {{-- TAMPILAN UNTUK TAMU (GUEST) --}}
                        <div class="bg-yellow-100/10 border border-yellow-600/50 text-yellow-500 px-4 py-3 rounded mb-6 text-center text-sm font-medium">
                            You must login before submitting a booking.
                        </div>

                        <div class="space-y-4 mb-8 opacity-50 pointer-events-none">
                            <div>
                                <label class="text-sm text-gray-400">Full Name</label>
                                <input type="text" disabled class="w-full bg-[#111] border border-gray-700 rounded p-2 mt-1">
                            </div>
                            <div>
                                <label class="text-sm text-gray-400">Email</label>
                                <input type="text" disabled class="w-full bg-[#111] border border-gray-700 rounded p-2 mt-1">
                            </div>
                            <div>
                                <label class="text-sm text-gray-400">No. WhatsApp</label>
                                <input type="text" disabled class="w-full bg-[#111] border border-gray-700 rounded p-2 mt-1">
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-auto pt-6 border-t border-gray-700">
                            <a href="/booking" class="px-5 py-2 border border-gray-500 text-gray-300 rounded hover:bg-gray-700 transition">Back</a>
                            <div class="space-x-2">
                                <a href="{{ route('login') }}" class="px-6 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2 bg-gray-600 text-white font-bold rounded hover:bg-gray-500 transition">Register</a>
                                @endif
                            </div>
                        </div>

                    @else
                        {{-- TAMPILAN UNTUK USER LOGIN --}}
                        <div class="space-y-4 mb-8">
                            <div>
                                <label class="text-sm text-gray-400">Full Name</label>
                                <input type="text" readonly value="{{ Auth::user()->name }}" class="w-full bg-[#1a1a1a] border border-gray-700 rounded p-2 mt-1 text-gray-300 focus:ring-0">
                            </div>
                            <div>
                                <label class="text-sm text-gray-400">Email</label>
                                <input type="email" readonly value="{{ Auth::user()->email }}" class="w-full bg-[#1a1a1a] border border-gray-700 rounded p-2 mt-1 text-gray-300 focus:ring-0">
                            </div>
                            <div>
                                <label class="text-sm text-gray-400">No. WhatsApp</label>
                                <input type="text" readonly value="{{ Auth::user()->phone_number }}" class="w-full bg-[#1a1a1a] border border-gray-700 rounded p-2 mt-1 text-gray-300 focus:ring-0">
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-auto pt-6 border-t border-gray-700">
                            <a href="/booking" class="px-5 py-2 border border-gray-500 text-gray-300 rounded hover:bg-gray-700 transition">Back</a>
                            
                            <form action="{{ route('booking.confirm') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-6 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition shadow-lg shadow-red-600/30">
                                    Confirm & Book
                                </button>
                            </form>
                        </div>
                    @endauth

                </div>
            </div>

        </div>
    </div>
</x-app-layout>