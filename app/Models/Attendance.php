<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['barber_id', 'date', 'status', 'keterangan'];

    // Relasi balik ke Barber
    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }
}