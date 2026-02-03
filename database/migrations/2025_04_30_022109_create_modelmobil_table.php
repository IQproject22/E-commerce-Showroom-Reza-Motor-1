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
        Schema::create('modelmobil', function (Blueprint $table) {
            $table->id();
        $table->unsignedBigInteger('brandmobil_id');
            $table->string('nama');
            $table->string('transmisi');
            $table->string('tahun');
            $table->string('warna');
            $table->string('platnomor')->nullable();
            $table->text('foto')->nullable();
            $table->timestamps();
            $table->foreign('brandmobil_id')->references('id')->on('brandmobils')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelmobil');
    }
};
