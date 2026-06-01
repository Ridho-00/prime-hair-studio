<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Siapkan Query Dasar (Ambil relasi user, barber, service)
        $query = Appointment::with(['user', 'barber', 'service'])
                    ->orderBy('booking_date', 'asc')
                    ->orderBy('booking_time', 'asc');

        // 2. Filter Tanggal (Jika admin milih tanggal, jika tidak default hari ini)
        $filterDate = $request->input('date', Carbon::today()->toDateString());
        $query->whereDate('booking_date', $filterDate);

        // 3. Filter Status (Opsional)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $appointments = $query->get();

        // 4. Hitung Statistik Khusus Hari Ini
        $today = Carbon::today();
        $stats = [
            'total' => Appointment::whereDate('booking_date', $today)->count(),
            'completed' => Appointment::whereDate('booking_date', $today)->where('status', 'completed')->count(),
            'cancelled' => Appointment::whereDate('booking_date', $today)->where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact('appointments', 'filterDate', 'stats'));
    }
}