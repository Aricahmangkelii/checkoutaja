<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 30)->default('Belum Dibayar')->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            }
        });

        // Rapikan pesanan lama supaya laporan penjualan tidak kosong.
        DB::table('orders')->whereIn('status', ['Diproses', 'Dikirim', 'Selesai'])
            ->update(['payment_status' => 'Dibayar', 'paid_at' => DB::raw('updated_at')]);
        DB::table('orders')->where('status', 'Dibatalkan')
            ->update(['payment_status' => 'Dibatalkan']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
            if (Schema::hasColumn('orders', 'payment_status')) {
                $table->dropColumn('payment_status');
            }
        });
    }
};
