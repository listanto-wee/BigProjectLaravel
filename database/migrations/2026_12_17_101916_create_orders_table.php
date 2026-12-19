<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
        $table->unsignedBigInteger('created_by')->nullable();
        $table->string('order_code')->unique();
        $table->date('start_date');
        $table->date('end_date');
        $table->decimal('total_price', 12, 2)->default(0);
        $table->decimal('deposit', 12, 2)->default(0);
        $table->enum('status', ['draft', 'confirmed', 'ongoing', 'completed', 'cancelled'])->default('draft');
        $table->dateTime('returned_at')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
