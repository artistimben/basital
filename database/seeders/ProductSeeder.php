<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpec;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Kategorileri slug ile al
        $cats = Category::pluck('id', 'slug');

        $urunler = [
            // İşlemciler
            [
                'category_id' => $cats['islemciler'] ?? null,
                'name'        => 'AMD Ryzen 5 5600',
                'slug'        => 'amd-ryzen-5-5600',
                'description' => 'Mükemmel oyun performansı sunan 6 çekirdekli, 12 iş parçacıklı işlemci. AM4 soket uyumlu.',
                'price'       => 3499.00,
                'stock'       => 45,
                'featured'    => true,
                'specs'       => [['Soket', 'AM4'], ['Çekirdek', '6'], ['Frekans', '3.5 GHz']],
            ],
            [
                'category_id' => $cats['islemciler'] ?? null,
                'name'        => 'Intel Core i5-13600K',
                'slug'        => 'intel-core-i5-13600k',
                'description' => '14 çekirdek (6P+8E) ile üstün oyun ve içerik üretimi performansı sunan işlemci.',
                'price'       => 7299.00,
                'stock'       => 30,
                'featured'    => true,
                'specs'       => [['Soket', 'LGA1700'], ['Çekirdek', '14'], ['Frekans', '3.5 GHz']],
            ],
            // Ekran Kartları
            [
                'category_id' => $cats['ekran-kartlari'] ?? null,
                'name'        => 'MSI GeForce RTX 4060 GAMING X',
                'slug'        => 'msi-rtx-4060-gaming-x',
                'description' => '8 GB GDDR6 bellek, DLSS 3 desteği ve düşük güç tüketimiyle yüksek FPS sağlayan ekran kartı.',
                'price'       => 12999.00,
                'stock'       => 20,
                'featured'    => true,
                'specs'       => [['VRAM', '8 GB GDDR6'], ['TDP', '115W']],
            ],
            [
                'category_id' => $cats['ekran-kartlari'] ?? null,
                'name'        => 'ASUS ROG STRIX RX 7800 XT OC',
                'slug'        => 'asus-rog-rx-7800xt',
                'description' => '16 GB GDDR6 bellekli, AMD FSR 3.0 destekli üst segment ekran kartı.',
                'price'       => 19499.00,
                'stock'       => 12,
                'featured'    => false,
                'specs'       => [['VRAM', '16 GB GDDR6'], ['TDP', '263W']],
            ],
            // Anakartlar
            [
                'category_id' => $cats['anakartlar'] ?? null,
                'name'        => 'GIGABYTE B550 AORUS ELITE',
                'slug'        => 'gigabyte-b550-aorus-elite',
                'description' => 'AMD Ryzen 5000 serisi için mükemmel, çift M.2, PCIe 4.0 destekli ATX anakart.',
                'price'       => 3999.00,
                'stock'       => 25,
                'featured'    => false,
                'specs'       => [['Soket', 'AM4'], ['Form Faktörü', 'ATX'], ['RAM Tipi', 'DDR4']],
            ],
            [
                'category_id' => $cats['anakartlar'] ?? null,
                'name'        => 'MSI PRO Z790-P WIFI',
                'slug'        => 'msi-pro-z790-p-wifi',
                'description' => 'Intel 12. ve 13. Nesil uyumlu, WiFi 6E ve 2.5G LAN destekli ATX anakart.',
                'price'       => 5299.00,
                'stock'       => 18,
                'featured'    => false,
                'specs'       => [['Soket', 'LGA1700'], ['Form Faktörü', 'ATX'], ['RAM Tipi', 'DDR5']],
            ],
            // RAM Bellekler
            [
                'category_id' => $cats['ram-bellekler'] ?? null,
                'name'        => 'Kingston FURY Beast DDR4 16 GB 3200 MHz',
                'slug'        => 'kingston-fury-beast-16gb-ddr4',
                'description' => '2x8 GB DDR4 3200 MHz, Intel XMP desteği, siyah tasarım.',
                'price'       => 1299.00,
                'stock'       => 60,
                'featured'    => false,
                'specs'       => [['Kapasite', '16 GB'], ['Hız', '3200 MHz'], ['RAM Tipi', 'DDR4']],
            ],
            // Depolama
            [
                'category_id' => $cats['depolama'] ?? null,
                'name'        => 'Samsung 980 Pro 1 TB NVMe SSD',
                'slug'        => 'samsung-980-pro-1tb',
                'description' => 'PCIe 4.0 NVMe, 7000 MB/s okuma hızı, oyunlar için ultra hızlı depolama.',
                'price'       => 2399.00,
                'stock'       => 40,
                'featured'    => true,
                'specs'       => [['Kapasite', '1 TB'], ['Arayüz', 'PCIe 4.0 NVMe']],
            ],
            // Güç Kaynakları
            [
                'category_id' => $cats['guc-kaynaklari'] ?? null,
                'name'        => 'Corsair RM750e 750W 80+ Gold',
                'slug'        => 'corsair-rm750e-750w',
                'description' => '750W tam modüler, 80+ Gold sertifikalı, sessiz fan teknolojisi.',
                'price'       => 2899.00,
                'stock'       => 22,
                'featured'    => false,
                'specs'       => [['Güç', '750W'], ['Sertifika', '80+ Gold']],
            ],
            // Kasalar
            [
                'category_id' => $cats['kasalar'] ?? null,
                'name'        => 'NZXT H5 Flow RGB Mid-Tower',
                'slug'        => 'nzxt-h5-flow-rgb',
                'description' => 'Şık cam panel, ön ve arka RGB fan, ATX+Micro-ATX uyumlu Mid-Tower kasa.',
                'price'       => 2199.00,
                'stock'       => 15,
                'featured'    => true,
                'specs'       => [['Form Faktörü', 'ATX'], ['Tip', 'Mid-Tower']],
            ],
        ];

        foreach ($urunler as $urun) {
            if (!$urun['category_id']) continue;

            $specs = $urun['specs'] ?? [];
            unset($urun['specs']);

            $product = Product::create(array_merge($urun, ['is_active' => true]));

            foreach ($specs as [$name, $value]) {
                ProductSpec::create([
                    'product_id' => $product->id,
                    'spec_name'  => $name,
                    'spec_value' => $value,
                ]);
            }
        }
    }
}
