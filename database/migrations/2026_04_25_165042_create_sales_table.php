<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->integer('quantity');
            $table->decimal('purchase_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->decimal('profit', 15, 2);
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->enum('delivery_method', ['ambil', 'kirim']);
            $table->text('customer_address')->nullable();
            
            // KOLOM YANG MENYEBABKAN ERROR JIKA TIDAK ADA:
            $table->enum('status', ['Menunggu Pembayaran', 'Dibayar', 'Diproses', 'Dikirim', 'Selesai'])->default('Menunggu Pembayaran');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};