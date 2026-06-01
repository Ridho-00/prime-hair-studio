<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Barber;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $barbers = Barber::all();
        
        // Ambil data absen hari ini
        $attendancesToday = Attendance::where('date', $today)->get()->keyBy('barber_id');
        
        // Hitung statistik hari ini
        $hadirCount = $attendancesToday->where('status', 'hadir')->count();
        $izinCutiCount = $attendancesToday->whereIn('status', ['izin', 'cuti'])->count();
        $sakitCount = $attendancesToday->where('status', 'sakit')->count();

        // Ambil riwayat selain hadir (Sakit, Izin, dll)
        $history = Attendance::with('barber')
            ->where('status', '!=', 'hadir')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('admin.attendance', compact(
            'barbers', 'attendancesToday', 'hadirCount', 'izinCutiCount', 'sakitCount', 'history', 'today'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barber_id' => 'required|exists:barbers,id',
            'status' => 'required|in:hadir,izin,cuti,sakit,alfa',
            'keterangan' => 'nullable|string|max:255'
        ]);

        // Simpan atau Update absen hari ini
        Attendance::updateOrCreate(
            [
                'barber_id' => $request->barber_id,
                'date' => Carbon::today()->toDateString(),
            ],
            [
                'status' => $request->status,
                'keterangan' => in_array($request->status, ['izin', 'cuti', 'sakit']) ? $request->keterangan : null,
            ]
        );

        return back()->with('success', 'Status absensi berhasil diperbarui!');
    }
}