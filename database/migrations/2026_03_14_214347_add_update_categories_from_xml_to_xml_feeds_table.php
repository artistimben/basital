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
            $table->boolean('update_categories_from_xml')->default(true)->after('category_separator');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('xml_feeds', function (Blueprint $table) {
            $table->dropColumn('update_categories_from_xml');
        });
    }
};
