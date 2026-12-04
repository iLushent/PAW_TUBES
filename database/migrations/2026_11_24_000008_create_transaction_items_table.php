<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            // Item ikut terhapus bila transaksi induknya dihapus
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            // Produk tidak boleh dihapus bila sudah pernah terjual
            $table->foreignId('product_id')->constrained()->restrictOnDelete();

            // Snapshot harga saat transaksi, supaya laporan lama tidak berubah
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 15, 2); // price x quantity
            $table->timestamps();

            $table->index(['transaction_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};