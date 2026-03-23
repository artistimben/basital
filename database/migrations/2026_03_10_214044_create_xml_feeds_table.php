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
        Schema::create('xml_feeds', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kaynak Adı
            $table->string('url')->nullable(); // XML URL
            $table->string('file_path')->nullable(); // Yüklenen Dosya (URL yoksa)
            $table->string('product_tag')->nullable(); // Ürün Kapsayıcı Etiketi
            $table->string('primary_key')->nullable(); // Stok Kodu / Barkod (Eşleştirme anahtarı)
            $table->string('category_separator')->default(' > '); // Kategori ayırıcı
            $table->json('field_mapping')->nullable(); // Alan eşleştirmeleri
            $table->json('category_mapping')->nullable(); // Kategori eşleştirmeleri
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_import_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xml_feeds');
    }
};
