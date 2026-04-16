<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finances', function (Blueprint $table) {
            $table->string('invoice_code')->nullable()->after('type');
            $table->string('receipt_image')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('finances', function (Blueprint $table) {
            $table->dropColumn(['invoice_code', 'receipt_image']);
        });
    }
};
