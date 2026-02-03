<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('customer', function (Blueprint $table) {
            // Tambahkan kolom baru untuk marketing_id setelah kolom 'nama'
            $table->foreignId('marketing_id')->nullable()->after('nama')->constrained('users');
        });
    }
    public function down(): void {
        Schema::table('customer', function (Blueprint $table) {
            // Perintah untuk membatalkan (jika perlu)
            $table->dropForeign(['marketing_id']);
            $table->dropColumn('marketing_id');
        });
    }
};
