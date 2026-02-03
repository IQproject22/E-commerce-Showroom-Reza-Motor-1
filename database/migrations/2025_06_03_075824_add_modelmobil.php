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
        Schema::table('modelmobil', function (Blueprint $table) {
            $table->string('harga')->nullable()->after('platnomor');
            $table->string('bahanbakar')->nullable()->after('harga');
            $table->string('kilometer')->nullable()->after('transmisi');

             // Sesuaikan tipe data dan constraint
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modelmobil', function (Blueprint $table) {
            $table->dropColumn([
                'harga',
                'bahanbakar',
                'kilometer',
            ]);
        });
    }
};
