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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nomor_resi')->nullable()->after('status_pesanan');
            $table->string('lokasi_terkini')->default('Pesanan diterima & sedang dikemas di Gudang DISIT Malang')->after('nomor_resi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['nomor_resi', 'lokasi_terkini']);
        });
    }
};
