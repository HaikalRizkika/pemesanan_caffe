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
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'kode')) {
                $table->string('kode')->unique()->after('id');
            }
            if (!Schema::hasColumn('barangs', 'nama')) {
                $table->string('nama')->after('kode');
            }
            if (!Schema::hasColumn('barangs', 'harga')) {
                $table->decimal('harga', 15, 2)->default(0)->after('supplier_id');
            }
            if (!Schema::hasColumn('barangs', 'stok')) {
                $table->integer('stok')->default(0)->after('harga');
            }
            if (!Schema::hasColumn('barangs', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('stok');
            }
            if (!Schema::hasColumn('barangs', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (Schema::hasColumn('barangs', 'gambar')) {
                $table->dropColumn('gambar');
            }
            if (Schema::hasColumn('barangs', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
            if (Schema::hasColumn('barangs', 'stok')) {
                $table->dropColumn('stok');
            }
            if (Schema::hasColumn('barangs', 'harga')) {
                $table->dropColumn('harga');
            }
            if (Schema::hasColumn('barangs', 'nama')) {
                $table->dropColumn('nama');
            }
            if (Schema::hasColumn('barangs', 'kode')) {
                $table->dropColumn('kode');
            }
        });
    }
};
