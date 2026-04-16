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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama perusahaan
            $table->string('company_code')->unique()->nullable(); // Kode perusahaan
            $table->text('description')->nullable(); // Deskripsi
            $table->string('address')->nullable(); // Alamat
            $table->string('city')->nullable(); // Kota
            $table->string('province')->nullable(); // Provinsi
            $table->string('phone')->nullable(); // No. Telepon
            $table->string('email')->nullable(); // Email
            $table->string('website')->nullable(); // Website
            $table->string('pic_name')->nullable(); // Nama PIC (Person in Charge)
            $table->string('pic_phone')->nullable(); // No. Telepon PIC
            $table->string('pic_email')->nullable(); // Email PIC
            $table->unsignedBigInteger('created_by')->nullable(); // Dibuat oleh (Super Admin)
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
