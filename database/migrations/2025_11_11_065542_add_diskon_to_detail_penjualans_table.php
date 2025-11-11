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
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->decimal('diskon_persen', 5, 2)->default(0)->after('harga_satuan');
            $table->decimal('diskon_nominal', 15, 2)->default(0)->after('diskon_persen');
            $table->decimal('total_setelah_diskon', 15, 2)->default(0)->after('subtotal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->dropColumn(['diskon_persen', 'diskon_nominal', 'total_setelah_diskon']);
        });
    }
};
