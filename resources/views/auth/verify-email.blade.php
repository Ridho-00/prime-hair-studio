<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400 text-center">
        {{ __('Kami telah mengirimkan kode OTP 6 digit ke email kamu. Silakan periksa kotak masuk atau folder spam, lalu masukkan kodenya di bawah ini untuk mengaktifkan akunmu.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400 text-center bg-green-900/30 py-2 rounded">
            {{ __('Kode OTP baru telah berhasil dikirim ulang ke emailmu!') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verify.otp') }}">
        @csrf
        <div>
            <x-input-label for="otp" value="{{ __('Masukkan Kode OTP') }}" class="text-center w-full" />
            <x-text-input id="otp" class="block mt-2 w-full text-center tracking-[1em] text-3xl font-bold py-3" type="text" name="otp" required autofocus placeholder="------" maxlength="6" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2 text-center" />
        </div>

        <div class="mt-6 flex flex-col gap-4">
            <x-primary-button class="w-full justify-center py-3 text-lg">
                {{ __('Verifikasi Akun') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('Kirim Ulang OTP') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm text-red-600 hover:text-red-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>