<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure the table has `is_active` column first
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('role');
            }
        });

        // Add company relation
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'company_id')) {
                $table->unsignedBigInteger('company_id')->nullable()->after('is_active');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');
            }
        });

        // Temporarily expand role column so we can normalize values safely.
        DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(50) NOT NULL");
        DB::statement("UPDATE `users` SET `role` = 'admin_operator' WHERE `role` = 'admin'");
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('super_admin','admin_operator','pegawai') NOT NULL DEFAULT 'admin_operator'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'company_id')) {
                $table->dropForeign(['company_id']);
                $table->dropColumn('company_id');
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        // Note: role enum cannot easily be reverted automatically.
    }
};
