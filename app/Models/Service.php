<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'duration', 'description','is_transfer_enabled','transfer_disabled_reason'];

    // TAMBAHKAN KODE INI ⬇️
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}