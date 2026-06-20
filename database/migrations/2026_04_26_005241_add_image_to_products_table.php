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
        // Kode ini akan menambahkan kolom 'image' ke tabel 'products' yang sudah ada
        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kode ini untuk menghapus kolom 'image' jika migrasi di-rollback
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};