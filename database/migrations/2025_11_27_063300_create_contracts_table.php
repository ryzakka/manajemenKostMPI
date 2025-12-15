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
    Schema::create('contracts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained()->onDelete('cascade'); // Siapa penghuninya
        $table->foreignId('room_id')->constrained()->onDelete('cascade');   // Di kamar mana
        
        $table->date('start_date'); // Mulai sewa
        $table->date('end_date');   // Selesai sewa
        $table->decimal('price_per_month', 12, 2); // Harga deal saat itu
        $table->enum('status', ['active', 'finished', 'cancelled', 'booked'])->default('booked');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
