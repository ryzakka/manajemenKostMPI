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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('room_number')->unique(); // No Kamar (misal: A1)
        $table->integer('floor')->default(1);    // Lantai
        $table->string('type')->nullable();      // Tipe (Standard/VIP)
        $table->decimal('price', 12, 2);         // Harga
        // Status kamar
        $table->enum('status', ['available', 'occupied', 'maintenance', 'booked'])->default('available');
        $table->text('description')->nullable(); // Fasilitas/Kondisi
        $table->timestamps();
    });
}


};
