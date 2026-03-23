<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('builder_part_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('builder_part_id')->constrained('builder_parts')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['builder_part_id', 'category_id']);
        });

        // Migrate existing single category_id into pivot
        $parts = DB::table('builder_parts')->whereNotNull('category_id')->get();
        foreach ($parts as $part) {
            DB::table('builder_part_category')->insert([
                'builder_part_id' => $part->id,
                'category_id' => $part->category_id,
            ]);
        }

        Schema::table('builder_parts', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('builder_parts', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('slug')->constrained('categories')->nullOnDelete();
        });

        $pivot = DB::table('builder_part_category')->get();
        foreach ($pivot as $row) {
            DB::table('builder_parts')->where('id', $row->builder_part_id)->update(['category_id' => $row->category_id]);
        }

        Schema::dropIfExists('builder_part_category');
    }
};
