<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->restrictOnDelete();
            $t->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $t->string('movement_type', 32);
            $t->unsignedBigInteger('quantity');
            $t->unsignedBigInteger('reference_id')->nullable();
            $t->string('reference_type')->nullable();
            $t->string('note')->nullable();
            $t->timestamp('moved_at')->useCurrent();
            $t->index(['product_id', 'moved_at']); // Product history and date-range aggregation.
            $t->index(['warehouse_id', 'moved_at']);
            $t->index(['movement_type', 'moved_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
