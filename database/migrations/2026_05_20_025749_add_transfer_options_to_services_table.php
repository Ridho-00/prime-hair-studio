<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Kolom untuk menyalakan/mematikan transfer (default: true/nyala)
            $table->boolean('is_transfer_enabled')->default(true)->after('description');
            // Kolom untuk menyimpan alasan jika transfer dimatikan
            $table->string('transfer_disabled_reason')->nullable()->after('is_transfer_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['is_transfer_enabled', 'transfer_disabled_reason']);
        });
    }
};