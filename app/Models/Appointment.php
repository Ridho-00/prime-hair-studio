<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi melalui mass assignment.
     * 
     * @var array
     */
    protected $fillable = [
        'user_id', 
        'barber_id', 
        'service_id', 
        'booking_date', 
        'booking_time', 
        'status', 
        'booking_type', 
        'address', 
        'payment_method', 
        'rating',           // Kolom rating baru
        'review_comment'    // Kolom review baru
    ];

    // --- Relasi Tabel ---

    /**
     * Relasi ke model User (Pelanggan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Barber (Kapster)
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }

    /**
     * Relasi ke model Service (Layanan)
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}