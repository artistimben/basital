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
        if (Schema::hasColumn('categories', 'margin_percent')) {
            return;
        }
        Schema::table('categories', function (Blueprint $table) {
            $table->decimal('margin_percent', 5, 2)->nullable()->after('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('categories', 'margin_percent')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('margin_percent');
            });
        }
    }
};
