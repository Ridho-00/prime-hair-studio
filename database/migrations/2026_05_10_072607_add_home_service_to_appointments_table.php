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
        Schema::table('appointments', function (Blueprint $table) {
            // Tambah kolom booking_type (default-nya ke studio)
            $table->string('booking_type')->default('in_store')->after('status');
            // Tambah kolom alamat (boleh kosong kalau datang ke studio)
            $table->text('address')->nullable()->after('booking_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['booking_type', 'address']);
        });
    }
};