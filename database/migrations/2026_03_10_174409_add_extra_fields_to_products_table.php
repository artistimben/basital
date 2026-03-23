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
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('name');
            $table->decimal('purchase_price', 10, 2)->nullable()->after('price');
            $table->string('barcode')->nullable()->after('brand');
            $table->decimal('desi', 8, 2)->nullable()->after('stock');
            $table->integer('vat')->default(20)->after('price');
            $table->json('additional_images')->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['brand', 'purchase_price', 'barcode', 'desi', 'vat', 'additional_images']);
        });
    }
};
