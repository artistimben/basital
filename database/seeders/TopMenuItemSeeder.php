<?php

namespace Database\Seeders;

use App\Models\TopMenuItem;
use Illuminate\Database\Seeder;

class TopMenuItemSeeder extends Seeder
{
    public function run(): void
    {
        if (TopMenuItem::exists()) {
            return;
        }

        $items = [
            ['title' => 'Ana Sayfa', 'url' => '/', 'sort_order' => 0],
            ['title' => 'Ürünler', 'url' => '/urunler', 'sort_order' => 1],
            ['title' => 'PC Topla', 'url' => '/pc-topla', 'sort_order' => 2],
            ['title' => 'Kampanyalar', 'url' => '/kampanyalar', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            TopMenuItem::create(array_merge($item, ['is_active' => true]));
        }
    }
}
