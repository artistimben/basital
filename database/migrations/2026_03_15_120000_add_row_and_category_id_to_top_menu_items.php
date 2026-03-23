<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('top_menu_items', function (Blueprint $table) {
            $table->string('row', 20)->default('top')->after('id'); // 'top' | 'category'
            $table->foreignId('category_id')->nullable()->after('url')->constrained('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('top_menu_items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['row', 'category_id']);
        });
    }
};
