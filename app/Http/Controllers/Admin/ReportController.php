<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Barber;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        
        // 1. Metrik Pendapatan
        $thisMonthStart = $now->copy()->startOfMonth();
        $thisMonthEnd = $now->copy()->endOfMonth();
        
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonth()->endOfMonth();

        $revenueThisMonth = Appointment::join('services', 'appointments.service_id', '=', 'services.id')
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('booking_date', [$thisMonthStart, $thisMonthEnd])
            ->sum('services.price');

        $revenueLastMonth = Appointment::join('services', 'appointments.service_id', '=', 'services.id')
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('booking_date', [$lastMonthStart, $lastMonthEnd])
            ->sum('services.price');
            
        $revenueDiffPercent = $revenueLastMonth > 0 ? (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100 : 0;

        // 2. Metrik Janji Temu
        $appointmentsThisMonth = Appointment::whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('booking_date', [$thisMonthStart, $thisMonthEnd])
            ->count();
            
        $appointmentsLastMonth = Appointment::whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('booking_date', [$lastMonthStart, $lastMonthEnd])
            ->count();
            
        $appointmentsDiffPercent = $appointmentsLastMonth > 0 ? (($appointmentsThisMonth - $appointmentsLastMonth) / $appointmentsLastMonth) * 100 : 0;

        // 3. Kepuasan Pelanggan
        $avgRating = Appointment::whereNotNull('rating')->avg('rating');
        $totalReviews = Appointment::whereNotNull('rating')->count();

        // 4. Trend Pendapatan (6 Bulan Terakhir)
        $sixMonthsAgo = $now->copy()->subMonths(5)->startOfMonth();
        $monthlyRevenue = Appointment::join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('SUM(services.price) as total')
            )
            ->whereIn('status', ['confirmed', 'completed'])
            ->where('booking_date', '>=', $sixMonthsAgo)
            ->groupBy('month')
            ->orderBy(DB::raw('MIN(booking_date)'), 'ASC')
            ->get()
            ->keyBy('month');
            
        $trendData = [];
        $trendLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $monthNum = $monthDate->month;
            $trendLabels[] = substr(strtoupper($monthDate->locale('id')->translatedFormat('F')), 0, 3);
            $trendData[] = isset($monthlyRevenue[$monthNum]) ? $monthlyRevenue[$monthNum]->total : 0;
        }

        // 5. Jam Sibuk
        $morning = Appointment::whereIn('status', ['confirmed', 'completed'])
            ->whereTime('booking_time', '>=', '09:00:00')
            ->whereTime('booking_time', '<=', '12:00:00')
            ->count();
            
        $afternoon = Appointment::whereIn('status', ['confirmed', 'completed'])
            ->whereTime('booking_time', '>', '12:00:00')
            ->whereTime('booking_time', '<=', '17:00:00')
            ->count();
            
        $evening = Appointment::whereIn('status', ['confirmed', 'completed'])
            ->whereTime('booking_time', '>', '17:00:00')
            ->whereTime('booking_time', '<=', '21:00:00')
            ->count();
            
        $totalPeak = $morning + $afternoon + $evening;
        $morningPct = $totalPeak > 0 ? round(($morning / $totalPeak) * 100) : 0;
        $afternoonPct = $totalPeak > 0 ? round(($afternoon / $totalPeak) * 100) : 0;
        $eveningPct = $totalPeak > 0 ? round(($evening / $totalPeak) * 100) : 0;

        // 6. Layanan Terpopuler
        $topServices = Appointment::join('services', 'appointments.service_id', '=', 'services.id')
            ->select('services.name', DB::raw('COUNT(appointments.id) as total_used'), DB::raw('SUM(services.price) as total_revenue'))
            ->whereIn('status', ['confirmed', 'completed'])
            ->groupBy('services.id', 'services.name')
            ->orderBy('total_used', 'DESC')
            ->limit(3)
            ->get();

        // 7. Barber Berprestasi
        $topBarbers = Appointment::join('barbers', 'appointments.barber_id', '=', 'barbers.id')
            ->select('barbers.id', 'barbers.name', 'barbers.photo', DB::raw('COUNT(appointments.id) as total_jobs'), DB::raw('AVG(appointments.rating) as avg_rating'))
            ->whereIn('status', ['confirmed', 'completed'])
            ->groupBy('barbers.id', 'barbers.name', 'barbers.photo')
            ->orderBy('avg_rating', 'DESC')
            ->orderBy('total_jobs', 'DESC')
            ->limit(3)
            ->get();

        return view('admin.reports.index', compact(
            'revenueThisMonth', 'revenueDiffPercent',
            'appointmentsThisMonth', 'appointmentsDiffPercent',
            'avgRating', 'totalReviews',
            'trendLabels', 'trendData',
            'morningPct', 'afternoonPct', 'eveningPct',
            'topServices', 'topBarbers'
        ));
    }
}