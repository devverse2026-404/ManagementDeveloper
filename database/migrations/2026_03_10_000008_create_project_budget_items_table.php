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
        Schema::create('project_budget_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('category'); // HARGA POKOK PRODUKSI, OVERHEAD COST, dll
            $table->string('sub_category')->nullable(); // A, B, C, I, II, etc
            $table->string('item_name'); // deskripsi item
            
            // Plan columns
            $table->decimal('plan_qty', 15, 2)->nullable();
            $table->decimal('plan_unit_price', 15, 2)->nullable();
            $table->decimal('plan_total', 15, 2)->nullable();
            
            // Actual columns
            $table->decimal('actual_qty', 15, 2)->nullable();
            $table->decimal('actual_unit_price', 15, 2)->nullable();
            $table->decimal('actual_total', 15, 2)->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_budget_items');
    }
};
