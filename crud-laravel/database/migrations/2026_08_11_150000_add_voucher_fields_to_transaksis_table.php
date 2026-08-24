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
        Schema::table('transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksis', 'diskon')) {
                $table->integer('diskon')->default(0)->after('total_harga');
            }

            if (!Schema::hasColumn('transaksis', 'kode_voucher')) {
                $table->string('kode_voucher')->nullable()->after('diskon');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'kode_voucher')) {
                $table->dropColumn('kode_voucher');
            }

            if (Schema::hasColumn('transaksis', 'diskon')) {
                $table->dropColumn('diskon');
            }
        });
    }
};
