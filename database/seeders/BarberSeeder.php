<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barber;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        Barber::create([
            'name' => 'Rusdi',
            'specialist' => 'Haircut',
            // image dibiarkan kosong/null dulu, nanti bisa diisi manual nama filenya di HeidiSQL
        ]);

        Barber::create([
            'name' => 'Edward',
            'specialist' => 'Coloring',
        ]);
    }
}