<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil data pesanan khusus HARI INI yang belum dibatalkan
        $today = \Carbon\Carbon::today()->toDateString();
        
        $appointmentsToday = Appointment::with(['user', 'barber', 'service'])
            ->where('booking_date', $today)
            ->where('status', '!=', 'cancelled')
            ->orderBy('booking_time', 'asc')
            ->get();

        return view('admin.dashboard', compact('appointmentsToday'));
    }
}