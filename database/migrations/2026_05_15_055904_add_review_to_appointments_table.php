<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->integer('rating')->nullable()->after('status'); // Simpan angka 1-5
            $table->text('review_comment')->nullable()->after('rating'); // Simpan komentar
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['rating', 'review_comment']);
        });
    }
};
