<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek dulu, kalau kolom specialist BELUM ADA, baru buat
        if (!Schema::hasColumn('barbers', 'specialist')) {
            Schema::table('barbers', function (Blueprint $table) {
                $table->string('specialist')->nullable()->after('photo'); // Sesuaikan dengan tipe data sebelumnya
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            //
        });
    }
};
