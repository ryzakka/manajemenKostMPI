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
    Schema::create('tenants', function (Blueprint $table) {
        $table->id();
        // Hubungkan ke tabel users (bisa null jika belum punya akun login)
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        
        $table->string('name');
        $table->string('nik')->unique()->nullable(); // KTP
        $table->string('phone');
        $table->string('emergency_contact')->nullable();
        $table->enum('status', ['active', 'inactive'])->default('active'); // Masih ngekost/sudah keluar
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
