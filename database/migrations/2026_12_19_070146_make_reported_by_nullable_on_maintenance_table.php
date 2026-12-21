<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk mengubah kolom reported_by di tabel maintenance
return new class extends Migration
{
    // Dijalankan saat "php artisan migrate"
    public function up(): void
    {
        Schema::table('maintenance', function (Blueprint $table) {
            // reported_by dibuat boleh kosong, change() artinya mengubah kolom yang sudah ada
            $table->unsignedBigInteger('reported_by')->nullable()->change();
        });
    }

    // Dijalankan saat rollback: kembalikan seperti semula
    public function down(): void
    {
        Schema::table('maintenance', function (Blueprint $table) {
            // reported_by dibuat wajib diisi lagi
            $table->unsignedBigInteger('reported_by')->nullable(false)->change();
        });
    }
};