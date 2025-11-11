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
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('suppliers', 'telepon')) {
                $table->string('telepon')->nullable();
            }
            if (!Schema::hasColumn('suppliers', 'alamat')) {
                $table->text('alamat')->nullable();
            }
            if (!Schema::hasColumn('suppliers', 'kota')) {
                $table->string('kota')->nullable();
            }
            if (!Schema::hasColumn('suppliers', 'kode_pos')) {
                $table->string('kode_pos')->nullable();
            }
            if (!Schema::hasColumn('suppliers', 'catatan')) {
                $table->text('catatan')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['email', 'telepon', 'alamat', 'kota', 'kode_pos', 'catatan']);
        });
    }
};
