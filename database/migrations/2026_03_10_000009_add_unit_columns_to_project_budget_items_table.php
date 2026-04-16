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
        Schema::table('project_budget_items', function (Blueprint $table) {
            $table->string('plan_unit')->nullable()->after('plan_qty');
            $table->string('actual_unit')->nullable()->after('actual_qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_budget_items', function (Blueprint $table) {
            $table->dropColumn(['plan_unit', 'actual_unit']);
        });
    }
};