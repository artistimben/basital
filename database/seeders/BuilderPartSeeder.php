<?php

namespace Database\Seeders;

use App\Models\BuilderPart;
use Illuminate\Database\Seeder;

class BuilderPartSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['label' => 'İşlemci (CPU)', 'slug' => 'cpu', 'sort_order' => 1, 'is_required' => true],
            ['label' => 'Anakart', 'slug' => 'motherboard', 'sort_order' => 2, 'is_required' => true],
            ['label' => 'RAM Bellek', 'slug' => 'ram', 'sort_order' => 3, 'is_required' => true],
            ['label' => 'Ekran Kartı', 'slug' => 'gpu', 'sort_order' => 4, 'is_required' => false],
            ['label' => 'Depolama', 'slug' => 'storage', 'sort_order' => 5, 'is_required' => false],
            ['label' => 'Kasa', 'slug' => 'case', 'sort_order' => 6, 'is_required' => false],
            ['label' => 'Güç Kaynağı', 'slug' => 'psu', 'sort_order' => 7, 'is_required' => false],
        ];

        foreach ($defaults as $row) {
            BuilderPart::firstOrCreate(
                ['slug' => $row['slug']],
                ['label' => $row['label'], 'sort_order' => $row['sort_order'], 'is_required' => $row['is_required']]
            );
        }
    }
}
