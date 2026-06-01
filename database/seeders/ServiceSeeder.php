<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'name' => 'Basic Haircut',
            'price' => 50000,
            'duration' => 60,
            'description' => 'Potong rambut rapi standar dengan cuci dan hair styling.'
        ]);

        Service::create([
            'name' => 'Hair Coloring',
            'price' => 150000,
            'duration' => 120,
            'description' => 'Pewarnaan rambut full sesuai request pelanggan.'
        ]);

        Service::create([
            'name' => 'Perming',
            'price' => 200000,
            'duration' => 120,
            'description' => 'Pengeritingan rambut gaya Korea / modern.'
        ]);
    }
}