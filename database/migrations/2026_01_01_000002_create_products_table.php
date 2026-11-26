<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('name');
            $t->string('sku')->unique();
            $t->text('description')->nullable();
            $t->decimal('base_price', 12, 2);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['category_id', 'is_active']);
            $t->index('name'); // Supports category filtering and common name search/sort.
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
