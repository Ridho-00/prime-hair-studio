<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#e5e2e1] leading-tight">
            {{ __('Book Your Barber') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#131313] text-[#e5e2e1] antialiased pb-24">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="rounded-3xl border border-[#2D2D2D] bg-emerald-500/10 p-4 mb-6 text-[#d8f3dc] shadow-xl shadow-[#0f2611]/20 text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('booking.review.post') }}" method="POST" id="bookingForm">
                @csrf
                
                {{-- INPUT TERSEMBUNYI --}}
                <input type="hidden" name="barber_id" id="selected_barber" required>
                <input type="hidden" name="service_id" id="selected_service" required>
                <input type="hidden" name="booking_date" id="selected_date" value="{{ $selectedDate }}" required>
                <input type="hidden" name="booking_time" id="selected_time" required>

                {{-- SECTION 1: PILIH KAPSTER --}}
                <div class="mb-10">
<h3 class="text-xl font-bold mb-4 border-b border-[#2D2D2D] pb-2 text-[#e5e2e1]">1. Choose Your Star</h3>
                
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($barbers as $barber)
                            <div class="barber-card cursor-pointer rounded-3xl border border-[#2D2D2D] overflow-hidden hover:border-[#a5d0b9] transition duration-300 flex flex-col h-full bg-[#1c1b1b]/80"
                                 data-specialists="{{ $barber->specialist }}"
                                 onclick="selectBarber('{{ $barber->id }}', this)">
                                
                                @if($barber->photo)
                                    <img src="{{ asset('images/barbers/' . $barber->photo) }}" alt="{{ $barber->name }}" class="w-full h-32 object-cover grayscale transition duration-300">
                                @else
                                    <div class="w-full h-32 bg-[#1c1b1b] flex items-center justify-center text-[#8b938d]">
                                        No Image
                                    </div>
                                @endif
                                
                                <div class="p-3 text-center flex-grow flex flex-col justify-center">
                                    <p class="font-bold text-sm">{{ strtoupper($barber->name) }}</p>
                                    <p class="text-xs text-[#8b938d] mt-1">{{ $barber->specialist ?? 'Belum ada spesialisasi' }}</p>
                                 
                                    {{-- BLOK RATING BINTANG --}}
                                    <div class="flex items-center justify-center mt-1.5 space-x-1">
                                        @if($barber->reviews_count > 0)
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            <span class="text-sm font-bold text-white">{{ number_format($barber->appointments_avg_rating, 1) }}</span>
                                            <span class="text-xs text-[#8b938d]">({{ $barber->reviews_count }})</span>
                                        @else
                                            <span class="text-xs font-semibold text-[#8b938d] bg-[#1c1b1b] px-2 py-0.5 rounded">Baru</span>
                                        @endif
                                    </div>
                                    {{-- AKHIR BLOK RATING BINTANG --}}

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- SECTION 2: PILIH LAYANAN --}}
                <div class="mb-10">
                    <h3 class="text-xl font-bold mb-4 border-b border-[#2D2D2D] pb-2 text-[#e5e2e1]">2. Choose Your Service</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="servicesContainer">
                        @foreach($services as $service)
                            <div onclick="selectService('{{ $service->id }}', this)" 
                                 data-service-id="{{ $service->id }}"
                                 data-service-name="{{ strtolower($service->name) }}"
                                 class="service-card rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-5 cursor-pointer hover:border-[#a5d0b9] transition duration-300 hidden">
                                <h4 class="text-lg font-bold text-[#e5e2e1]">{{ $service->name }}</h4>
                                <p class="text-[#f9a826] font-bold mb-2">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                                <p class="text-[#8b938d] text-sm">{{ $service->description }}</p>
                                <p class="text-xs text-[#8b938d] mt-3 font-semibold text-right">Est. {{ $service->duration }} Menit</p>
                            </div>
                        @endforeach
                        <div id="servicePlaceholder" class="col-span-full text-center py-6 text-[#8b938d] italic">
                            Pilih kapster terlebih dahulu untuk melihat layanan yang tersedia.
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: PILIH TANGGAL & JAM --}}
                <div class="mb-10">
                    <h3 class="text-xl font-bold mb-4 border-b border-[#2D2D2D] pb-2 text-[#e5e2e1]">3. Choose Date & Time</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        {{-- Bagian Kalender Kiri --}}
                        <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20">
                            <div class="flex justify-between items-center mb-6">
                                <a href="?date={{ $currentDate->copy()->subMonth()->toDateString() }}" class="p-2 rounded-xl border border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <svg class="w-4 h-4 text-[#8b938d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </a>
                                <h4 class="font-bold text-lg">{{ $currentDate->format('F Y') }}</h4>
                                <a href="?date={{ $currentDate->copy()->addMonth()->toDateString() }}" class="p-2 rounded-xl border border-[#2D2D2D] hover:bg-[#1b4332]/10 transition">
                                    <svg class="w-4 h-4 text-[#8b938d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>

                            <div class="grid grid-cols-7 gap-1 text-center mb-2">
                                @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                                    <div class="text-xs font-bold text-[#8b938d] pb-2 border-b border-[#2D2D2D]">{{ $day }}</div>
                                @endforeach
                            </div>

                            <div class="grid grid-cols-7 gap-1 text-center">
                                @for($i = 0; $i < $startDayOfWeek; $i++)
                                    <div class="p-2 rounded-md bg-[#131313]/80"></div>
                                @endfor

                                @for($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $thisDate = $currentDate->copy()->day($day)->toDateString();
                                        $isPast = $currentDate->copy()->day($day)->isBefore(\Carbon\Carbon::today());
                                        $isSelected = $thisDate == $selectedDate;
                                    @endphp

                                    @if($isPast)
                                        <div class="p-2 rounded-md bg-[#131313] text-[#8b938d] border border-[#2D2D2D] cursor-not-allowed text-sm">
                                            {{ $day }}
                                        </div>
                                    @else
                                        {{-- TOMBOL TANGGAL DENGAN AJAX --}}
                                        <button type="button" 
                                            onclick="refreshTimes('{{ $thisDate }}', this)"
                                            class="date-btn p-2 rounded-md text-sm transition duration-200
                                            {{ $isSelected ? 'border-[#a5d0b9] bg-[#1b4332] text-[#e5e2e1] font-bold' : 'border-[#2D2D2D] hover:border-[#a5d0b9] hover:bg-[#131313] text-[#8b938d]' }}">
                                            {{ $day }}
                                        </button>
                                    @endif
                                @endfor
                            </div>
                        </div>

                        {{-- Bagian Jam Kanan --}}
                        <div class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-4 h-fit">
                            <label class="block text-sm font-bold mb-4 border-b border-[#2D2D2D] pb-2 text-[#e5e2e1]">Jam Tersedia</label>
                            
                            <div class="grid grid-cols-3 gap-3">
                                @foreach($workingHours as $time)
                                    <button type="button" disabled 
                                        data-time="{{ $time }}"
                                        onclick="selectTime('{{ $time }}', this)"
                                        class="time-btn group py-2 px-1 text-sm rounded bg-[#131313] border border-[#2D2D2D] text-[#8b938d] flex flex-col items-center justify-center opacity-50 cursor-not-allowed transition duration-300">
                                        <span>{{ $time }}</span>
                                        <span class="status-text text-[10px]">Pilih Kapster Dulu</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-[#e5e2e1] mb-2">Metode Layanan</label>
                    <div class="flex gap-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="booking_type" value="in_store" class="peer sr-only" checked onchange="toggleAddressField()">
                            <div class="px-4 py-2 rounded-lg border-2 border-[#2D2D2D] peer-checked:border-[#a5d0b9] peer-checked:bg-[#1b4332] peer-checked:text-[#d4f1d7] text-[#e5e2e1] transition">
                                🏢 Datang ke Studio
                            </div>
                        </label>
                        
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="booking_type" value="home_service" class="peer sr-only" onchange="toggleAddressField()">
                            <div class="px-4 py-2 rounded-lg border-2 border-[#2D2D2D] peer-checked:border-[#a5d0b9] peer-checked:bg-[#1b4332] peer-checked:text-[#d4f1d7] text-[#e5e2e1] transition">
                                🛵 Panggil ke Rumah
                            </div>
                        </label>
                    </div>
                </div>

                <div id="address_field" class="mb-6 hidden">
                    <label for="address" class="block text-sm font-bold text-[#e5e2e1] mb-2">
                        Alamat Lengkap & Patokan Rumah
                        <span class="text-red-500 text-xs font-normal ml-2">*Wajib diisi untuk Home Service</span>
                    </label>
                    
                    <textarea id="address" name="address" data-default="{{ $lastAddress ?? '' }}" rows="3" class="w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#e5e2e1] shadow-sm focus:border-[#a5d0b9] focus:ring-[#a5d0b9]" placeholder="Contoh: Jl. Ahmad Yani No. 12 (Pagar Hitam, depan warung sembako)">{{ old('address', $lastAddress ?? '') }}</textarea>
                    
                    @if(!empty($lastAddress))
                        <p class="text-xs text-emerald-300 mt-1 italic">✨ Menggunakan alamat dari profil. Boleh diedit jika lokasi berbeda.</p>
                    @endif
                </div>

                <div class="mt-8 text-center">
                    <button type="submit" id="submitBtn" class="bg-[#1b4332] hover:bg-[#264b36] text-[#d4f1d7] font-bold py-3 px-12 rounded-3xl transition duration-300 opacity-50 cursor-not-allowed" disabled>
                        REVIEW BOOKING
                    </button>
                    <p id="warningText" class="text-red-400 text-sm mt-2">Silakan pilih kapster, layanan, dan jam terlebih dahulu.</p>
                </div>
            </form>

        </div>
    </div>

    {{-- JAVASCRIPT AJAX --}}
    <script>
        let bookedData = @json($bookedTimesByBarber);
        let passedData = @json($passedTimes ?? []); 

        function selectBarber(id, element) {
            document.getElementById('selected_barber').value = id;
            
            // 1. Reset semua kartu kapster ke tampilan awal (abu-abu)
            document.querySelectorAll('.barber-card').forEach(card => {
                card.classList.remove('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]/20');
                card.classList.add('border', 'border-[#2D2D2D]', 'bg-[#1c1b1b]/80');
                card.querySelector('img') ? card.querySelector('img').classList.add('grayscale') : null;
            });
            
            // 2. Kunci tampilan kartu yang dipilih (border hijau tebal)
            element.classList.remove('border', 'border-[#2D2D2D]', 'bg-[#1c1b1b]/80');
            element.classList.add('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]/20');
            element.querySelector('img') ? element.querySelector('img').classList.remove('grayscale') : null;
            
            // --- LOGIKA FILTER LAYANAN (BARU) ---
            document.getElementById('servicePlaceholder').style.display = 'none'; // Sembunyikan pesan placeholder
            
            // Ambil spesialisasi kapster, pecah jadi array, dan ubah ke huruf kecil semua agar cocok
            let specialistsString = element.getAttribute('data-specialists') || "";
            let specialistsArray = specialistsString.split(',').map(item => item.trim().toLowerCase());
            
            let selectedServiceHidden = document.getElementById('selected_service');
            let isCurrentServiceValid = false;

            // Tampilkan/Sembunyikan kartu layanan berdasarkan array spesialisasi
            document.querySelectorAll('.service-card').forEach(card => {
                let serviceName = card.getAttribute('data-service-name');
                let serviceId = card.getAttribute('data-service-id');

                if (specialistsArray.includes(serviceName)) {
                    card.style.display = 'block'; // Tampilkan layanan ini
                    
                    // Cek jika layanan ini sedang terpilih (untuk memastikan pilihan tetap valid)
                    if (selectedServiceHidden.value === serviceId) {
                        isCurrentServiceValid = true;
                    }
                } else {
                    card.style.display = 'none';  // Sembunyikan layanan ini
                    // Kembalikan ke warna abu-abu (reset) jika sebelumnya terpilih
                    card.classList.remove('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]/20');
                    card.classList.add('border', 'border-[#2D2D2D]', 'bg-[#1c1b1b]/80');
                }
            });

            // Jika layanan yang sudah diklik pelanggan ternyata disembunyikan, hapus data inputannya
            if (!isCurrentServiceValid) {
                selectedServiceHidden.value = "";
            }
            // ------------------------------------

            updateTimeSlotsUI(); 
            document.getElementById('selected_time').value = "";
            checkFormReady();
        }

        function updateTimeSlotsUI() {
            const selectedBarberId = document.getElementById('selected_barber').value;
            if (!selectedBarberId) return; 

            const bookedTimesForThisBarber = bookedData[selectedBarberId] || []; 
            const timeButtons = document.querySelectorAll('.time-btn');

            timeButtons.forEach(btn => {
                const timeValue = btn.getAttribute('data-time');
                btn.className = "time-btn group py-2 px-1 text-sm rounded flex flex-col items-center justify-center transition duration-300";

                if (passedData.includes(timeValue)) {
                    btn.disabled = true;
                    btn.classList.add('bg-[#131313]', 'text-[#8b938d]', 'border', 'border-[#2D2D2D]', 'cursor-not-allowed', 'opacity-50');
                    btn.querySelector('.status-text').innerText = '(Lewat)';
                } else if (bookedTimesForThisBarber.includes(timeValue)) {
                    btn.disabled = true;
                    btn.classList.add('bg-red-900/30', 'text-red-500', 'border', 'border-red-900/50', 'cursor-not-allowed');
                    btn.querySelector('.status-text').innerText = '(Booked)';
                } else {
                    btn.disabled = false;
                    btn.classList.add('bg-[#131313]', 'border', 'border-[#2D2D2D]', 'text-[#8b938d]', 'hover:border-[#a5d0b9]', 'hover:text-white', 'cursor-pointer');
                    btn.querySelector('.status-text').innerText = 'Pilih';
                    btn.querySelector('.status-text').classList.add('opacity-0', 'group-hover:opacity-100');
                }
            });
        }

        function selectService(id, element) {
            document.getElementById('selected_service').value = id;
            
            // 1. Reset semua kartu layanan
            document.querySelectorAll('.service-card').forEach(card => {
                card.classList.remove('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]/20');
                card.classList.add('border', 'border-[#2D2D2D]', 'bg-[#1c1b1b]/80');
            });

            // 2. Kunci tampilan layanan yang dipilih (border hijau tebal)
            element.classList.remove('border', 'border-[#2D2D2D]', 'bg-[#1c1b1b]/80');
            element.classList.add('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]/20');
            
            checkFormReady();
        }

        function selectTime(time, element) {
            document.getElementById('selected_time').value = time;
            
            // 1. Reset semua tombol jam yang aktif
            document.querySelectorAll('.time-btn:not(:disabled)').forEach(btn => {
                btn.classList.remove('border-2', 'border-[#a5d0b9]', 'text-white', 'bg-[#1b4332]/40');
                btn.classList.add('border', 'border-[#2D2D2D]', 'bg-[#131313]');
            });

            // 2. Kunci tampilan jam yang dipilih (border hijau tebal)
            element.classList.remove('border', 'border-[#2D2D2D]', 'bg-[#131313]');
            element.classList.add('border-2', 'border-[#a5d0b9]', 'text-white', 'bg-[#1b4332]/40');
            
            checkFormReady();
        }

        async function refreshTimes(dateStr, element) {
            // Visual feedback di kalender
            document.querySelectorAll('.date-btn').forEach(btn => {
                btn.classList.remove('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]', 'text-[#e5e2e1]', 'font-bold');
                btn.classList.add('border', 'border-[#2D2D2D]', 'hover:border-[#a5d0b9]', 'hover:bg-[#131313]', 'text-[#8b938d]');
            });
            
            element.classList.remove('border', 'border-[#2D2D2D]', 'hover:border-[#a5d0b9]', 'hover:bg-[#131313]', 'text-[#8b938d]');
            // Menambahkan border-2 di tanggal agar seragam
            element.classList.add('border-2', 'border-[#a5d0b9]', 'bg-[#1b4332]', 'text-[#e5e2e1]', 'font-bold');

            // Reset input
            document.getElementById('selected_date').value = dateStr;
            document.getElementById('selected_time').value = "";
            
            // Reset visual jam karena ganti tanggal
            document.querySelectorAll('.time-btn:not(:disabled)').forEach(btn => {
                btn.classList.remove('border-2', 'border-[#a5d0b9]', 'text-white', 'bg-[#1b4332]/40');
                btn.classList.add('border', 'border-[#2D2D2D]', 'bg-[#131313]');
            });
            
            checkFormReady();

            // Fetch AJAX
            try {
                const response = await fetch(`/api/booking-times?date=${dateStr}`);
                const data = await response.json();
                
                bookedData = data.bookedTimes;
                passedData = data.passedTimes;
                updateTimeSlotsUI();
            } catch (error) {
                console.error('Gagal mengambil data jadwal:', error);
            }
        }

        function checkFormReady() {
            const barber = document.getElementById('selected_barber').value;
            const service = document.getElementById('selected_service').value;
            const time = document.getElementById('selected_time').value;
            
            const btn = document.getElementById('submitBtn');
            const warning = document.getElementById('warningText');
            
            if (barber && service && time) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-700');
                btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                warning.style.display = 'none';
            } else {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed', 'bg-gray-700');
                btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                warning.style.display = 'block';
            }
        }
    </script>
    
    <script>
        function toggleAddressField() {
            const type = document.querySelector('input[name="booking_type"]:checked').value;
            const addressDiv = document.getElementById('address_field');
            const addressInput = document.getElementById('address');

            if (type === 'home_service') {
                addressDiv.classList.remove('hidden');
                addressInput.setAttribute('required', 'required');
                
                // LOGIKA BARU: Jika kotak teks kosong, panggil memori alamat dari 'data-default'
                if (addressInput.value.trim() === '') {
                    addressInput.value = addressInput.getAttribute('data-default');
                }
            } else {
                addressDiv.classList.add('hidden');
                addressInput.removeAttribute('required');
                // Kosongkan nilai saat disembunyikan agar data tidak bocor
                addressInput.value = ''; 
            }
        }
        
        // Jalankan sekali saat halaman dimuat
        document.addEventListener('DOMContentLoaded', toggleAddressField);
    </script>
</x-app-layout>