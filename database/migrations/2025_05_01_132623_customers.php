<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedBigInteger('brandmobil_id');
            $table->unsignedBigInteger('modelmobil_id');
            $table->enum('transmisi', ['Manual', 'Automatic']);
            $table->string('tahun');
            $table->string('warna');
            $table->string('platnomor');
            $table->enum('status', ['Aktif', 'Non-Aktif']);
            $table->string('nohp')->nullable();
            $table->json('dokumen')->nullable(); // untuk menyimpan banyak file
            $table->timestamps();

            // Foreign key constraints
            // $table->foreign('brandmobil_id')->references('id')->on('brandmobil')->onDelete('cascade');
            // $table->foreign('modelmobil_id')->references('id')->on('modelmobil')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
