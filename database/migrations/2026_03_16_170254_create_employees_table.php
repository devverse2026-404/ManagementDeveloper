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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id'); // FK ke companies
            $table->string('name'); // Nama pegawai
            $table->string('email')->unique(); // Email
            $table->string('phone')->nullable(); // No. Telepon
            $table->string('position')->nullable(); // Posisi/Jabatan
            $table->string('department')->nullable(); // Departemen
            $table->date('start_date')->nullable(); // Tanggal mulai kerja
            $table->string('identification_number')->nullable(); // No. ID (KTP, SIM, dll)
            $table->text('address')->nullable(); // Alamat
            $table->enum('status', ['active', 'inactive', 'on_leave'])->default('active');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->unsignedBigInteger('created_by')->nullable(); // Dibuat oleh
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
