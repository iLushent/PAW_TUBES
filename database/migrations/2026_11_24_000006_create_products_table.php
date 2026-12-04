<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();   // kode/SKU produk
            $table->string('name', 150)->index();
            $table->text('description')->nullable();

            // Master data: tidak boleh dihapus selama masih dipakai produk
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            // Supplier opsional: jika supplier dihapus, produk tetap ada
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('cost_price', 15, 2)->default(0);    // harga beli
            $table->decimal('selling_price', 15, 2)->default(0); // harga jual
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock')->default(5);    // batas alert stok menipis
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};