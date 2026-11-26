<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('city');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['city', 'is_active']); // Supports active warehouse lookup by city.
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
