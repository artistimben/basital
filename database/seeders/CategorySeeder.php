<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'İşlemciler', 'slug' => 'islemciler'],
            ['name' => 'Anakartlar', 'slug' => 'anakartlar'],
            ['name' => 'Ekran Kartları', 'slug' => 'ekran-kartlari'],
            ['name' => 'RAM Bellekler', 'slug' => 'ram-bellekler'],
            ['name' => 'Depolama', 'slug' => 'depolama'],
            ['name' => 'Kasalar', 'slug' => 'kasalar'],
            ['name' => 'Güç Kaynakları', 'slug' => 'guc-kaynaklari'],
            ['name' => 'Hazır Sistemler', 'slug' => 'hazir-sistemler'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
