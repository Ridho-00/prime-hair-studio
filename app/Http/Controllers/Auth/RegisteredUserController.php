<?php

namespace App\Http\Controllers\Auth;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // 1. Acak 6 Digit Angka OTP
        $otp = rand(100000, 999999);

        // 2. Simpan Data User + OTP ke Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5), // Waktu kadaluarsa 5 menit
        ]);

        // PENTING: Jangan gunakan event bawaan laravel agar link standar tidak terkirim
        // event(new Registered($user));

        // 3. Kirim Email OTP
        try {
            Mail::to($user->email)->send(new OtpMail($otp, $user->name));
        } catch (\Exception $e) {
            // Jika SMTP error, abaikan agar aplikasi tidak crash dan user tetap bisa login
            \Illuminate\Support\Facades\Log::error('Gagal kirim OTP: ' . $e->getMessage());
        }

        // 4. Login otomatis
        Auth::login($user);

        // 5. Lempar pelanggan ke halaman input OTP
        return redirect(route('verification.notice', absolute: false));
    }
}
