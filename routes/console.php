<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Appointment;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// --- SISTEM AUTO-COMPLETE BOOKING ---
Schedule::call(function () {
    // 1. Ambil semua appointment yang statusnya 'paid' (sudah dibayar)
    // Ingat: Bayar di Tempat statusnya masih 'pending', jadi admin yang klik selesai manual.
    $appointments = Appointment::with('service')
        ->where('status', 'confirmed') 
        ->get();

    foreach ($appointments as $appt) {
        // 2. Gabungkan tanggal dan jam mulai menjadi format waktu yang bisa dihitung
        $waktuMulai = Carbon::parse($appt->booking_date . ' ' . $appt->booking_time);
        
        // 3. Ambil durasi layanan (misal 60 menit)
        $durasi = $appt->service ? $appt->service->duration : 60;
        
        // --- 4. LOGIKA BARU: TAMBAHAN WAKTU HOME SERVICE ---
        if ($appt->booking_type == 'home_service') {
            $durasi += 60; // Tambah 60 menit untuk waktu perjalanan kapster
        }
        // ----------------------------------------------------

        // 5. Hitung jam berapa harusnya potong rambut (plus perjalanan) selesai
        $waktuSelesai = $waktuMulai->copy()->addMinutes($durasi);

        // 6. Jika waktu sekarang sudah melewati waktu selesai, ubah status!
        if (Carbon::now('Asia/Jakarta')->greaterThanOrEqualTo($waktuSelesai)) {
            $appt->update(['status' => 'completed']);
        }
    }
})->everyMinute(); // Jalankan pengecekan ini setiap 1 menit