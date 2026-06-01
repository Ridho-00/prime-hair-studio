<section class="rounded-3xl border border-[#2D2D2D] bg-[#1c1b1b]/80 p-6 shadow-xl shadow-[#0f1d2a]/20 backdrop-blur-xl space-y-6">
    @php /** @var \App\Models\User $user */ @endphp
    <header>
        <h2 class="text-2xl font-bold text-[#a5d0b9]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-[#8b938d]">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="profile_photo" :value="__('Foto Profil')" class="text-[#e5e2e1]" />
            @if($user->profile_photo)
                <div class="mt-2 mb-4">
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="w-20 h-20 rounded-full object-cover border-2 border-[#a5d0b9]">
                </div>
            @endif
            <input id="profile_photo" name="profile_photo" type="file" class="mt-1 block w-full text-sm text-[#8b938d] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#1b4332] file:text-[#a5d0b9] hover:file:bg-[#264b36] focus:outline-none" />
            <x-input-error class="mt-2 text-[#8b938d]" :messages="$errors->get('profile_photo')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" class="text-[#e5e2e1]" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#e5e2e1] focus:border-[#a5d0b9]" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-[#8b938d]" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#e5e2e1]" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#e5e2e1] focus:border-[#a5d0b9]" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2 text-[#8b938d]" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-[#e5e2e1]">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-[#8b938d] hover:text-[#e5e2e1] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#a5d0b9] dark:focus:ring-offset-[#131313]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="address" :value="__('Alamat Lengkap (Untuk Home Service)')" class="text-[#e5e2e1]" />
            <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#e5e2e1] focus:border-[#a5d0b9] focus:ring-[#a5d0b9] shadow-sm">{{ old('address', data_get($user, 'address')) }}</textarea>
            <x-input-error class="mt-2 text-[#8b938d]" :messages="$errors->get('address')" />
        </div>

        {{-- Input Nomor WhatsApp --}}
        <div>
            <x-input-label for="phone_number" :value="__('No. WhatsApp')" class="text-[#e5e2e1]" />
            <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full rounded-3xl border border-[#2D2D2D] bg-[#131313] text-[#e5e2e1] focus:border-[#a5d0b9]" :value="old('phone_number', data_get($user, 'phone_number'))" required autocomplete="tel" />
            <x-input-error class="mt-2 text-[#8b938d]" :messages="$errors->get('phone_number')" />
        </div>
        <div class="flex flex-wrap items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
