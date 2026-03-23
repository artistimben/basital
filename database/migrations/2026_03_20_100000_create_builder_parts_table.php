<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('builder_parts', function (Blueprint $table) {
            $table->id();
            $table->string('label');           // Örn: İşlemci (CPU)
            $table->string('slug', 50)->unique(); // Örn: cpu, motherboard
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_required')->default(false); // Sepete eklemek için zorunlu mu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('builder_parts');
    }
};
