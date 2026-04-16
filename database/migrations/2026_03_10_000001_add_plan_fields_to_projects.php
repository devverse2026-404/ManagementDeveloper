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
        Schema::table('projects', function (Blueprint $table) {
            $table->integer('planned_units')->default(0);
            $table->integer('planned_sales')->default(0);
            $table->decimal('planned_construction_budget', 15, 2)->default(0);
            $table->decimal('planned_marketing_budget', 15, 2)->default(0);
            $table->decimal('planned_revenue', 15, 2)->default(0);
            $table->decimal('planned_profit', 15, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'planned_units',
                'planned_sales',
                'planned_construction_budget',
                'planned_marketing_budget',
                'planned_revenue',
                'planned_profit',
            ]);
        });
    }
};