<nav x-data="{ open: false }" class="bg-[#121212] border-b border-[#2D2D2D] sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.png') }}" alt="Prime Hair Studio Logo" class="h-10 w-auto object-contain">
                            <h1 class="font-manrope font-bold tracking-widest uppercase text-xl font-black text-white tracking-tighter hidden sm:block">PRIME HAIR STUDIO</h1>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('booking')" :active="request()->routeIs('booking')">
                         {{ __('Booking') }}
                    </x-nav-link>
                    
                    {{-- Disembunyikan untuk Admin (Desktop) --}}
                    @if(Auth::user()?->is_admin == 0)
                        <x-nav-link :href="route('my-bookings')" :active="request()->routeIs('my-bookings')">
                            {{ __('My Bookings') }}
                        </x-nav-link>
                    @endif
                    
                    @if(Auth::user()?->is_admin == 1)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-[#a5d0b9] font-bold">
                            {{ __('Dashboard Bos') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.barbers.index')" :active="request()->routeIs('admin.barbers.*')" class="text-[#a5d0b9] font-bold">
                            {{ __('Kelola Kapster') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')" class="text-[#a5d0b9] font-bold">
                            {{ __('Kelola Layanan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.*')" class="text-[#a5d0b9] font-bold">
                            {{ __('Absensi Staff') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" class="text-[#a5d0b9] font-bold">
                            {{ __('Laporan Analitik') }}
                        </x-nav-link>
                        {{-- Menu Kalender Libur Baru --}}
                        <x-nav-link :href="route('admin.holidays.index')" :active="request()->routeIs('admin.holidays.*')" class="text-[#a5d0b9] font-bold">
                            {{ __('Kalender Libur') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#8b938d] bg-[#121212] hover:text-[#e5e2e1] focus:outline-none transition ease-in-out duration-150">
                            @auth
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}" class="w-6 h-6 rounded-full object-cover mr-2">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-[#1b4332] text-[#a5d0b9] flex items-center justify-center mr-2 text-xs font-bold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>{{ Auth::user()->name }}</div>
                            @else
                                <div>Tamu (Guest)</div>
                            @endauth
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @auth
                            {{-- Jika sudah login, tampilkan Profile dan Log Out --}}
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        @else
                            {{-- Jika tamu, tampilkan Log In dan Register --}}
                            <x-dropdown-link :href="route('login')">
                                {{ __('Log In') }}
                            </x-dropdown-link>
                            @if (Route::has('register'))
                                <x-dropdown-link :href="route('register')">
                                    {{ __('Register') }}
                                </x-dropdown-link>
                            @endif
                        @endauth
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#8b938d] hover:text-[#e5e2e1] hover:bg-[#1c1b1b] focus:outline-none focus:bg-[#1c1b1b] focus:text-[#e5e2e1] transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('booking')" :active="request()->routeIs('booking')">
                {{ __('Booking') }}
            </x-responsive-nav-link>
            
            {{-- Disembunyikan untuk Admin (Mobile) --}}
            @if(Auth::user()?->is_admin == 0)
                <x-responsive-nav-link :href="route('my-bookings')" :active="request()->routeIs('my-bookings')">
                    {{ __('My Bookings') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()?->is_admin == 1)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-[#a5d0b9] font-bold">
                    {{ __('Dashboard Bos') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.barbers.index')" :active="request()->routeIs('admin.barbers.*')" class="text-[#a5d0b9] font-bold">
                    {{ __('Kelola Kapster') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')" class="text-[#a5d0b9] font-bold">
                    {{ __('Kelola Layanan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.*')" class="text-[#a5d0b9] font-bold">
                    {{ __('Absensi Staff') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" class="text-[#a5d0b9] font-bold">
                    {{ __('Laporan Analitik') }}
                </x-responsive-nav-link>
                {{-- Menu Kalender Libur Baru --}}
                <x-responsive-nav-link :href="route('admin.holidays.index')" :active="request()->routeIs('admin.holidays.*')" class="text-[#a5d0b9] font-bold">
                    {{ __('Kalender Libur') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-[#2D2D2D]">
            <div class="px-4">
                @auth
                    <div class="flex items-center gap-3 mb-3">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#1b4332]">
                        @else
                            <div class="w-10 h-10 rounded-full bg-[#1b4332] text-[#a5d0b9] flex items-center justify-center text-lg font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-[#8b938d]">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                @else
                    <div class="font-medium text-base text-white">Tamu</div>
                    <div class="font-medium text-sm text-[#8b938d]">Silakan Login</div>
                @endauth
            </div> 

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>