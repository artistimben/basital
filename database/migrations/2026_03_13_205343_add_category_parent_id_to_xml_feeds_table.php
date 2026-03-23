<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('xml_feeds', function (Blueprint $table) {
            $table->foreignId('category_parent_id')->nullable()->after('category_separator')->constrained('categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('xml_feeds', function (Blueprint $table) {
            $table->dropForeign(['category_parent_id']);
        });
    }
};
