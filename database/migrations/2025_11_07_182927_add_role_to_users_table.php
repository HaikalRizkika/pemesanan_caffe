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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'kasir', 'manager'])->default('kasir')->after('email');
            $table->string('telepon')->nullable()->after('role');
            $table->text('alamat')->nullable()->after('telepon');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('alamat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'telepon', 'alamat', 'status']);
        });
    }
};
