<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'specialty'];

    // Tambahkan kode ini di dalam class Barber
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}