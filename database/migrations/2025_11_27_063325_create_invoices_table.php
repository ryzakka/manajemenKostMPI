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
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
        
        $table->string('invoice_number')->unique(); // No Tagihan
        $table->string('type')->default('rent');    // rent (sewa), denda, dll
        $table->decimal('amount', 12, 2);           // Jumlah tagihan
        $table->date('due_date');                   // Jatuh tempo
        $table->enum('status', ['unpaid', 'paid', 'overdue'])->default('unpaid');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
