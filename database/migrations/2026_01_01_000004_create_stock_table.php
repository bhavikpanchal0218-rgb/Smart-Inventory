<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('quantity')->default(0);
            $t->unsignedBigInteger('reserved_quantity')->default(0);
            $t->timestamps();
            $t->unique(['product_id', 'warehouse_id']); // One locked stock row per product/warehouse; prevents duplicates.
            $t->index(['warehouse_id', 'product_id']); // Supports warehouse-first inventory filters.
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
