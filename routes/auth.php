<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    // Rute memproses inputan OTP dari form
    Route::post('verify-otp', function (\Illuminate\Http\Request $request) {
        $request->validate(['otp' => 'required|numeric']);
        
        $user = auth()->user();

        // Cek apakah OTP cocok dan belum lewat batas waktu (5 menit)
        if ($user->otp == $request->otp && now()->lessThanOrEqualTo($user->otp_expires_at)) {
            $user->update([
                'email_verified_at' => now(), // Tandai email sudah diverifikasi
                'otp' => null,
                'otp_expires_at' => null
            ]);
            
            // Berhasil! Lempar ke dashboard
            return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi!');
        }

        // Kalau salah atau kadaluarsa, kembalikan dengan pesan error
        return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kadaluarsa.']);
    })->name('verify.otp');

    // Rute Kirim Ulang OTP
    Route::post('email/verification-notification', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();
        $otp = rand(100000, 999999); // Acak angka baru
        
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpMail($otp, $user->name));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal kirim ulang OTP: ' . $e->getMessage());
        }
        
        return redirect()->route('verification.notice')->with('status', 'verification-link-sent');
    })->middleware('throttle:6,1')->name('verification.send');

    // --- DI BAWAH INI ADALAH RUTE BAWAAN BREEZE YANG TADI HILANG ---
    
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // Ini rute logout yang bikin layar jadi hitam tadi
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});