<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel maintenance (data perawatan unit)
return new class extends Migration
{
    // Dijalankan saat "php artisan migrate"
    public function up(): void
    {
        Schema::create('maintenance', function (Blueprint $table) {
            // Primary key otomatis
            $table->id();
            // Unit yang dirawat, unit tidak bisa dihapus jika punya riwayat maintenance
            $table->foreignId('product_unit_id')->constrained('product_units')->restrictOnDelete();
            // User yang melaporkan, user tidak bisa dihapus jika punya laporan
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            // Keterangan kerusakan
            $table->text('issue');
            // Biaya perawatan, 2 angka di belakang koma, bawaannya 0
            $table->decimal('maintenance_cost', 12, 2)->default(0);
            // Tanggal mulai perawatan
            $table->date('start_date');
            // Tanggal selesai, kosong selama belum selesai
            $table->date('end_date')->nullable();
            // Status proses perawatan, bawaannya "reported"
            $table->enum('status', ['reported', 'repairing', 'completed'])->default('reported');
            // Catatan tambahan, boleh kosong
            $table->text('notes')->nullable();
            // Kolom created_at dan updated_at
            $table->timestamps();
        });
    }

    // Dijalankan saat rollback: hapus tabel jika ada
    public function down(): void
    {
        Schema::dropIfExists('maintenance');
    }
};