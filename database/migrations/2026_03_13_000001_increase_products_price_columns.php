<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite test ortamında MODIFY sözdizimi desteklenmez.
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE products MODIFY price DECIMAL(14,2) NULL');
        DB::statement('ALTER TABLE products MODIFY purchase_price DECIMAL(14,2) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE products MODIFY price DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE products MODIFY purchase_price DECIMAL(10,2) NULL');
    }
};
