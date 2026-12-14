<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('email');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(10)->after('price');
            }
            if (!Schema::hasColumn('products', 'city')) {
                $table->string('city')->nullable()->after('stock');
            }
            if (!Schema::hasColumn('products', 'province')) {
                $table->string('province')->nullable()->after('city');
            }
        });
    }

    public function down(): void
    {
        //
    }
};