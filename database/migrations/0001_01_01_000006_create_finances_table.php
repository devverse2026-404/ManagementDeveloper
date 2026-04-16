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
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->enum('type', ['cash_in', 'cash_out']); // Pemasukan atau Pengeluaran
            $table->enum('category', [
                'penjualan',           // CASH IN
                'pemasukan_lain',      // CASH IN
                'tanah',               // CASH OUT
                'konstruksi',          // CASH OUT
                'pajak',               // CASH OUT
                'marketing',           // CASH OUT
                'overhead',            // CASH OUT
                'administrasi',        // CASH OUT
                'modal'                // CASH OUT (Capital)
            ]);
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->string('payment_method')->nullable(); // Transfer, Cash, Cek, dll
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
