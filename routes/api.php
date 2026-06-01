<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Appointment;

Route::post('/midtrans/callback', function (Request $request) {
    $serverKey = env('MIDTRANS_SERVER_KEY');
    
    // 1. Verifikasi Keamanan Signature Key
    $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
    
    if ($hashed !== $request->signature_key) {
        return response()->json(['message' => 'Invalid signature'], 403);
    }

    // 2. Ambil ID Appointment dari order_id (PRIME-timestamp-ID)
    $parts = explode('-', $request->order_id);
    $appointmentId = end($parts); 

    $appointment = Appointment::find($appointmentId);
    if (!$appointment) {
        return response()->json(['message' => 'Booking tidak ditemukan'], 404);
    }

    // 3. Update Status
    $transactionStatus = $request->transaction_status;
    
    if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
        $appointment->update(['status' => 'completed']);
    } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
        $appointment->update(['status' => 'cancelled']);
    }

    return response()->json(['message' => 'Callback diterima']);
});