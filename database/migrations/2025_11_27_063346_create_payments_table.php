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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained()->onDelete('cascade'); // Bayar untuk tagihan mana
        
        $table->decimal('amount_paid', 12, 2); // Jumlah yang dibayar
        $table->date('paid_at');               // Tanggal bayar
        $table->string('payment_method');      // Transfer/Tunai
        $table->string('proof_image')->nullable(); // Foto bukti transfer
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
