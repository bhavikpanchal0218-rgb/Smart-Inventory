<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('slug')->unique();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['parent_id', 'is_active']); // Supports active-child tree traversal.
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
