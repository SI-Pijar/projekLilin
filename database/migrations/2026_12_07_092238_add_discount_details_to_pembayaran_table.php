<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('kode_diskon', 8)->nullable();
            $table->unsignedInteger('harga_awal')->nullable();
            $table->unsignedInteger('potongan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['kode_diskon', 'harga_awal', 'potongan']);
        });
    }
};
