<?php

use App\Models\Barber;
use App\Models\Service; 
use App\Models\Appointment;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AttendanceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Midtrans\Config;
use Midtrans\Snap;
use App\Mail\BookingMail;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (session()->has('booking_draft')) {
        return redirect()->route('booking.review');
    }

    // Mengambil 4 layanan pertama (atau layanan unggulan)
    $topServices = Service::limit(4)->get(); 

    // Mengambil 3 kapster dengan rating tertinggi
    $topBarbers = Barber::withAvg('appointments', 'rating')
        ->withCount(['appointments as reviews_count' => function ($query) {
            $query->whereNotNull('rating'); 
        }])
        ->orderByDesc('appointments_avg_rating')
        ->limit(3)
        ->get();

    // Mengambil 3 ulasan bintang 5 terbaru
    $recentReviews = Appointment::with(['user', 'service'])
        ->where('rating', 5)
        ->whereNotNull('review_comment')
        ->orderByDesc('updated_at')
        ->limit(3)
        ->get();

    // Mengambil nomor WA admin dari database
    $adminUser = \App\Models\User::where('is_admin', 1)->orWhere('id', 16)->first();
    $adminPhone = $adminUser ? $adminUser->phone_number : '6281234567890';
    
    // Format ke wa.me (jika berawalan 0, ubah jadi 62)
    if (str_starts_with($adminPhone, '0')) {
        $adminPhone = '62' . substr($adminPhone, 1);
    }

    return view('dashboard', compact('topServices', 'topBarbers', 'recentReviews', 'adminPhone'));
})->name('dashboard');

// --- API UNTUK AJAX KALENDER (TANPA RELOAD) ---
Route::get('/api/booking-times', function (Request $request) {
    $date = $request->query('date', \Carbon\Carbon::today()->toDateString());
    
    // Pastikan formatnya Y-m-d agar persis dengan database
    $formattedDate = \Carbon\Carbon::parse($date)->format('Y-m-d');
    $carbonDate = \Carbon\Carbon::parse($formattedDate);

    // --- LOGIKA SATPAM HARI LIBUR ---
    $isHoliday = $carbonDate->isFriday() || \App\Models\Holiday::where('holiday_date', $formattedDate)->exists();

    if ($isHoliday) {
        // JIKA LIBUR: Jadikan SEMUA jam buka sebagai "passedTimes" agar diblokir (disabled) oleh Frontend
        $blockedTimes = [];
        $start = \Carbon\Carbon::createFromTimeString('08:00');
        $end = \Carbon\Carbon::createFromTimeString('20:00');
        while ($start <= $end) {
            $blockedTimes[] = $start->format('H:i');
            $start->addHour();
        }
        return response()->json([
            'bookedTimes' => [],
            'passedTimes' => $blockedTimes
        ]);
    }
    // ----------------------------------------------
    
    $appointments = Appointment::with('service')
        ->whereDate('booking_date', $formattedDate)
        ->where('status', '!=', 'cancelled')
        ->get();

    $bookedTimesByBarber = [];
    $barbers = Barber::all();
    foreach ($barbers as $barber) {
        $bookedTimesByBarber[$barber->id] = []; 
    }
    
    foreach ($appointments as $appt) {
        $startTime = \Carbon\Carbon::parse($appt->booking_time);
        $durationMinutes = $appt->service ? $appt->service->duration : 60; 
        
        if ($appt->booking_type == 'home_service') {
            $durationMinutes += 60; 
        }

        $endTime = $startTime->copy()->addMinutes($durationMinutes);
        $currentSlot = $startTime->copy();
        
        while ($currentSlot < $endTime) {
            $bookedTimesByBarber[$appt->barber_id][] = $currentSlot->format('H:i');
            $currentSlot->addHour();
        }
    }

    $passedTimes = []; 
    $now = \Carbon\Carbon::now('Asia/Jakarta'); 
    
    if ($carbonDate->isToday()) {
        $start = \Carbon\Carbon::createFromTimeString('08:00');
        $end = \Carbon\Carbon::createFromTimeString('20:00');
        while ($start <= $end) {
            $timeString = $start->format('H:i');
            if ($timeString <= $now->format('H:i')) {
                $passedTimes[] = $timeString;
            }
            $start->addHour();
        }
    }

    return response()->json([
        'bookedTimes' => $bookedTimesByBarber,
        'passedTimes' => $passedTimes
    ]);
});

// 1. Halaman Form Booking 
Route::get('/booking', function (Request $request) {
    session()->forget('booking_draft');

    $barbers = Barber::withAvg('appointments', 'rating')
        ->withCount(['appointments as reviews_count' => function ($query) {
            $query->whereNotNull('rating'); 
        }])->get();

    $services = Service::all(); 
    $selectedDate = $request->query('date', \Carbon\Carbon::today()->toDateString());
    
    // Pastikan formatnya Y-m-d
    $formattedDate = \Carbon\Carbon::parse($selectedDate)->format('Y-m-d');
    $carbonDate = \Carbon\Carbon::parse($formattedDate);
    
    $lastAddress = Auth::check() ? Auth::user()->address : '';
    
    $appointments = Appointment::with('service')
        ->whereDate('booking_date', $formattedDate)
        ->where('status', '!=', 'cancelled')
        ->get();

    $bookedTimesByBarber = [];
    foreach ($barbers as $barber) {
        $bookedTimesByBarber[$barber->id] = []; 
    }
    
    foreach ($appointments as $appt) {
        $startTime = \Carbon\Carbon::parse($appt->booking_time);
        $durationMinutes = $appt->service ? $appt->service->duration : 60; 
        
        if ($appt->booking_type == 'home_service') {
            $durationMinutes += 60; 
        }
        
        $endTime = $startTime->copy()->addMinutes($durationMinutes);
        $currentSlot = $startTime->copy();
        
        while ($currentSlot < $endTime) {
            $bookedTimesByBarber[$appt->barber_id][] = $currentSlot->format('H:i');
            $currentSlot->addHour();
        }
    }

    // --- CEK LIBUR SEBELUM MENCETAK JAM ---
    $isHoliday = $carbonDate->isFriday() || \App\Models\Holiday::where('holiday_date', $formattedDate)->exists();
    
    $workingHours = [];
    $passedTimes = []; 
    $now = \Carbon\Carbon::now('Asia/Jakarta'); 
    $isToday = $carbonDate->isToday();

    $start = \Carbon\Carbon::createFromTimeString('08:00');
    $end = \Carbon\Carbon::createFromTimeString('20:00');
    
    while ($start <= $end) {
        $timeString = $start->format('H:i');
        
        // SELALU CETAK JAM agar tombol HTML tetap ada di layar
        $workingHours[] = $timeString;

        // LOGIKA PEMBLOKIRAN
        if ($isHoliday) {
            // Jika hari libur, blokir SEMUA jam
            $passedTimes[] = $timeString;
        } elseif ($isToday && $timeString <= $now->format('H:i')) {
            // Jika hari ini dan bukan libur, blokir jam yang sudah lewat saja
            $passedTimes[] = $timeString;
        }
        
        $start->addHour();
    }

    $currentDate = $carbonDate;
    $startOfMonth = $currentDate->copy()->startOfMonth();
    $endOfMonth = $currentDate->copy()->endOfMonth();
    $startDayOfWeek = $startOfMonth->dayOfWeek;
    $daysInMonth = $endOfMonth->day;

    return view('booking', compact('barbers', 'services', 'workingHours', 'selectedDate', 'currentDate', 'startDayOfWeek', 'daysInMonth', 'bookedTimesByBarber', 'passedTimes', 'lastAddress'));
})->name('booking');

// 2. Simpan Draft Booking
Route::post('/booking/review', function (Request $request) {
    // Tambahkan 'booking_type' dan 'address' ke dalam array only()
    session(['booking_draft' => $request->only('barber_id', 'service_id', 'booking_date', 'booking_time', 'booking_type', 'address')]);
    return redirect('/booking/review');
})->name('booking.review.post');

// 3. Halaman Review
Route::get('/booking/review', function () {
    $draft = session('booking_draft');
    if (!$draft) return redirect('/booking'); 

    $barber = Barber::find($draft['barber_id']);
    $service = Service::find($draft['service_id']); 
    
    if (!Auth::check()) {
        session(['url.intended' => url()->current()]);
    }

    return view('booking-review', compact('draft', 'barber', 'service'));
})->name('booking.review');


// --- HARUS LOGIN (TANPA SYARAT VERIFIED EMAIL) ---
Route::middleware(['auth'])->group(function () {
    
    Route::post('/booking/confirm', function () {
        $draft = session('booking_draft');
        if (!$draft) return redirect('/booking');

        // 1. Simpan ke Database dengan status PENDING
        $appointment = Appointment::create([
            'user_id' => Auth::id(),
            'barber_id' => $draft['barber_id'],
            'service_id' => $draft['service_id'], 
            'booking_date' => $draft['booking_date'],
            'booking_time' => $draft['booking_time'],
            'status' => 'pending',
            'booking_type' => $draft['booking_type'] ?? 'in_store',
            'address' => $draft['address'] ?? null,
        ]);

        $barber = Barber::find($draft['barber_id']);
        $service = Service::find($draft['service_id']);
        $tanggal = \Carbon\Carbon::parse($draft['booking_date'])->translatedFormat('l, d F Y');

        // ---------------------------------------------------------
        // 2. KIRIM NOTIFIKASI EMAIL (PENGGANTI FONNTE WA)
        // ---------------------------------------------------------
        $dataBooking = [
            'name' => Auth::user()->name,
            'service' => $service->name,
            'barber' => $barber->name,
            'date' => $tanggal,
            'time' => $draft['booking_time'] . ' WIB',
            'total' => $service->price,
            'booking_type' => $draft['booking_type'] ?? 'in_store',
            'address' => $draft['address'] ?? ''
        ];

        try {
            Mail::to(Auth::user()->email)->send(new BookingMail($dataBooking));
        } catch (\Exception $e) {
            // Abaikan jika email gagal terkirim agar proses booking tidak error
        }
        // ---------------------------------------------------------

        session()->forget('booking_draft'); 
        
        // 3. Alihkan ke halaman Pembayaran
        return redirect()->route('booking.payment', $appointment->id);
    })->name('booking.confirm');

    // --- RUTE BARU: HALAMAN PEMBAYARAN ---
    Route::get('/payment/{id}', function ($id) {
        $appointment = Appointment::with(['barber', 'service'])->findOrFail($id);

        if ($appointment->user_id != Auth::id() || $appointment->status != 'pending') {
            return redirect('/my-bookings');
        }

        // Konfigurasi Rahasia Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Data Transaksi untuk dikirim ke Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => 'PRIME-' . time() . '-' . $appointment->id, // Order ID unik
                'gross_amount' => $appointment->service->price, // Total harga
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone_number,
            ]
        ];

        // Minta Token Snap (Tiket Pop-up) ke Midtrans
        $snapToken = Snap::getSnapToken($params);

        return view('payment', compact('appointment', 'snapToken'));
    })->name('booking.payment');

    // Rute untuk opsi Bayar di Tempat
    Route::post('/payment/{id}/pay-on-site', function ($id) {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->user_id == Auth::id() && $appointment->status == 'pending') {
            // UPDATE: Catat metodenya sebagai 'cash'
            $appointment->update(['payment_method' => 'cash']);
            
            return redirect()->route('my-bookings')->with('success', 'Sip! Jadwal diamankan. Silakan bayar tunai langsung ke kapster saat kamu datang ya!');
        }
        return redirect()->route('my-bookings');
    })->name('booking.pay_on_site');

    // --- RUTE PENYELAMAT LOKAL SAAT SUKSES BAYAR ONLINE ---
    Route::get('/payment/{id}/success', function ($id) {
        $appointment = App\Models\Appointment::with(['user', 'service', 'barber'])->findOrFail($id);

        if ($appointment->user_id == Auth::id() && $appointment->status == 'pending') {
            $appointment->update([
                'status' => 'confirmed',
                'payment_method' => 'online'
            ]);
            
            // TEMBAK EMAIL KONFIRMASI LUNAS
            try {
                \Illuminate\Support\Facades\Mail::to($appointment->user->email)->send(new \App\Mail\BookingConfirmedMail($appointment));
            } catch (\Exception $e) {}

            return redirect()->route('my-bookings')->with('success', 'Mantap! Pembayaran Online berhasil dan jadwal sudah Dikonfirmasi!');
        }

        return redirect()->route('my-bookings');
    })->name('booking.payment_success');

    Route::get('/my-bookings', function () {
        $appointments = Appointment::where('user_id', Auth::id())
        ->with(['barber', 'service']) 
        ->orderBy('booking_date', 'asc') // Urutkan berdasarkan tanggal terdekat
        ->orderBy('booking_time', 'asc') // Lalu urutkan berdasarkan jam
        ->get();

        return view('my-bookings', compact('appointments'));
    })->name('my-bookings');

    // --- Rute untuk Membatalkan Booking ---
    Route::patch('/booking/{id}/cancel', function ($id) {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->user_id == Auth::id() && $appointment->status == 'pending') {
            $appointment->update(['status' => 'cancelled']);
            return back()->with('success', 'Booking berhasil dibatalkan.');
        }

        return back()->with('error', 'Booking tidak dapat dibatalkan.');
    })->name('booking.cancel');

    // --- RUTE BARU: HALAMAN DETAIL BOOKING ---
    Route::get('/booking/{id}/detail', function ($id) {
        $appointment = \App\Models\Appointment::with(['barber', 'service', 'user'])->findOrFail($id);

        // Keamanan: Cek apakah yang akses ini Admin atau bukan
        // (Asumsi kolom role admin kamu bernama 'usertype', sesuaikan jika berbeda misal 'role' == 'admin')
        $isAdmin = Auth::user()->usertype === 'admin'; 

        // Tolak jika bukan admin DAN bukan pemilik pesanan
        if (!$isAdmin && $appointment->user_id != Auth::id()) {
            abort(403, 'Anda tidak diizinkan melihat pesanan ini.');
        }

        return view('booking-detail', compact('appointment'));
    })->name('booking.show');

    // --- RUTE BARU: SIMPAN ULASAN PELANGGAN ---
    Route::post('/booking/{id}/review', function (Illuminate\Http\Request $request, $id) {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_comment' => 'nullable|string|max:500'
        ]);

        $appointment = \App\Models\Appointment::findOrFail($id);

        // Pastikan ini pesanan miliknya dan statusnya sudah selesai
        if ($appointment->user_id == Auth::id() && $appointment->status == 'completed') {
            $appointment->update([
                'rating' => $request->rating,
                'review_comment' => $request->review_comment
            ]);
            return back()->with('success', 'Terima kasih! Ulasanmu sangat berarti bagi kami.');
        }

        return back()->with('error', 'Kamu tidak dapat memberikan ulasan untuk pesanan ini.');
    })->name('booking.review.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// --- RUTE KHUSUS BOS (ADMIN) ---
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    // ⬇️ INI YANG SAYA PERBAIKI: Mengubah AdminController menjadi DashboardController ⬇️
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::get('/admin/barbers/create', [App\Http\Controllers\AdminBarberController::class, 'create'])->name('admin.barbers.create');
    Route::post('/admin/barbers', [App\Http\Controllers\AdminBarberController::class, 'store'])->name('admin.barbers.store');
    // --- CRUD KAPSTER ---
    Route::get('/admin/barbers', [App\Http\Controllers\AdminBarberController::class, 'index'])->name('admin.barbers.index');
    Route::delete('/admin/barbers/{id}', [App\Http\Controllers\AdminBarberController::class, 'destroy'])->name('admin.barbers.destroy');
    Route::get('/admin/barbers/{id}/edit', [App\Http\Controllers\AdminBarberController::class, 'edit'])->name('admin.barbers.edit');
    Route::put('/admin/barbers/{id}', [App\Http\Controllers\AdminBarberController::class, 'update'])->name('admin.barbers.update');
    // --- CRUD LAYANAN (SERVICES) ---
    Route::get('/admin/services', [App\Http\Controllers\AdminServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/admin/services/create', [App\Http\Controllers\AdminServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/admin/services', [App\Http\Controllers\AdminServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/admin/services/{id}/edit', [App\Http\Controllers\AdminServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/admin/services/{id}', [App\Http\Controllers\AdminServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/admin/services/{id}', [App\Http\Controllers\AdminServiceController::class, 'destroy'])->name('admin.services.destroy');
    // Rute AJAX untuk tambah layanan cepat
    Route::post('/admin/services/quick-add', [App\Http\Controllers\AdminBarberController::class, 'quickAddService'])->name('admin.services.quick-add');
    // --- ABSENSI ---
    Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance.index');
    Route::post('/admin/attendance', [AttendanceController::class, 'store'])->name('admin.attendance.store');

    // Rute untuk Update Status Manual oleh Admin
    Route::patch('/admin/appointments/{id}/status', function (Illuminate\Http\Request $request, $id) {
        $appointment = App\Models\Appointment::with(['user', 'service', 'barber'])->findOrFail($id);
        $appointment->update(['status' => $request->status]);

        // TEMBAK EMAIL OTOMATIS
        try {
            if ($request->status == 'confirmed') {
                \Illuminate\Support\Facades\Mail::to($appointment->user->email)->send(new \App\Mail\BookingConfirmedMail($appointment));
            } elseif ($request->status == 'completed') {
                \Illuminate\Support\Facades\Mail::to($appointment->user->email)->send(new \App\Mail\BookingCompletedMail($appointment));
            }
        } catch (\Exception $e) {
            // Abaikan jika email gagal agar tidak error di layar Bos
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui & Notifikasi Email Terkirim!');
    })->name('admin.appointments.updateStatus');

    // --- LAPORAN KEUANGAN ---
    Route::get('/admin/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');

    // --- MANAJEMEN HARI LIBUR ---
    Route::get('/admin/holidays', function () {
        // Ambil data libur mulai hari ini ke depan (yang sudah lewat tidak usah diurus)
        $holidays = \App\Models\Holiday::where('holiday_date', '>=', \Carbon\Carbon::today())
                        ->orderBy('holiday_date', 'asc')->get();
        return view('admin.holidays', compact('holidays'));
    })->name('admin.holidays.index');

    Route::post('/admin/holidays', function (Illuminate\Http\Request $request) {
        $request->validate([
            'holiday_date' => 'required|date|unique:holidays,holiday_date',
            'description' => 'required|string|max:255'
        ], [
            'holiday_date.unique' => 'Tanggal ini sudah didaftarkan sebagai hari libur.'
        ]);
        \App\Models\Holiday::create($request->all());
        return back()->with('success', 'Tanggal libur berhasil ditambahkan!');
    })->name('admin.holidays.store');

    Route::delete('/admin/holidays/{id}', function ($id) {
        \App\Models\Holiday::destroy($id);
        return back()->with('success', 'Tanggal libur dibatalkan (Toko buka kembali).');
    })->name('admin.holidays.destroy');
});

// Pintu khusus untuk menerima laporan otomatis dari Midtrans
Route::post('/midtrans/callback', function (Request $request) {
    $serverKey = env('MIDTRANS_SERVER_KEY');
    
    // Keamanan: Pastikan yang mengirim pesan ini benar-benar mesin Midtrans
    $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

    if ($hashed == $request->signature_key) {
        // Ambil ID pesanan (Karena format kita tadi: PRIME-waktu-ID)
        $parts = explode('-', $request->order_id);
        $appointmentId = end($parts);
        
        $appointment = Appointment::find($appointmentId);
        
        if ($appointment) {
            // Kalau sukses dibayar (Midtrans)
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                // UPDATE: Catat status confirmed dan metodenya 'online'
                $appointment->update([
                    'status' => 'confirmed',
                    'payment_method' => 'online'
                ]);
            }
        }
    }
    return response()->json(['message' => 'Laporan diterima dengan baik']);
});