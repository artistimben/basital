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
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'key')) {
                $table->string('key')->unique()->after('id');
            }
            if (! Schema::hasColumn('settings', 'value')) {
                $table->string('value')->nullable()->after('key');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $toDrop = [];
            if (Schema::hasColumn('settings', 'key')) {
                $toDrop[] = 'key';
            }
            if (Schema::hasColumn('settings', 'value')) {
                $toDrop[] = 'value';
            }
            if ($toDrop !== []) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
