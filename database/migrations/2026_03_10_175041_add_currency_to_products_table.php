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
            $table->string('currency')->default('TRY')->after('price');
        // Alış ve satış fiyatı için ayrı para birimleri olabilir, 
        // ama genellikle ürün tek bir döviz bazında girilir.
        });

        // Kurlar için basit bir ayarlar tablosu da gerekebilir
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code')->unique(); // USD, EUR
            $table->decimal('rate', 15, 4)->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
        Schema::dropIfExists('exchange_rates');
    }
};
