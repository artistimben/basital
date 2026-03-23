<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $specs = DB::table('product_specs')
            ->select('spec_name', 'spec_value')
            ->distinct()
            ->get();

        $attributeOrder = ['Marka' => 1, 'Model' => 2, 'Soket Yapısı' => 3, 'Soket' => 4, 'Chipset' => 5, 'RAM Tipi' => 6, 'Form Faktörü' => 7, 'TDP' => 8, 'Garanti' => 99];
        $attributeIds = [];

        foreach ($specs as $row) {
            $name = trim($row->spec_name ?? '');
            $value = trim($row->spec_value ?? '');
            if ($name === '' || $value === '') {
                continue;
            }
            if (!isset($attributeIds[$name])) {
                $order = $attributeOrder[$name] ?? 50;
                $id = DB::table('attributes')->insertGetId([
                    'name' => $name,
                    'sort_order' => $order,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $attributeIds[$name] = $id;
            }
            $attrId = $attributeIds[$name];
            $av = DB::table('attribute_values')->where('attribute_id', $attrId)->where('value', $value)->first();
            if (!$av) {
                DB::table('attribute_values')->insert([
                    'attribute_id' => $attrId,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $av = DB::table('attribute_values')->where('attribute_id', $attrId)->where('value', $value)->first();
            }
        }

        $productSpecs = DB::table('product_specs')->get();
        foreach ($productSpecs as $ps) {
            $name = trim($ps->spec_name ?? '');
            $value = trim($ps->spec_value ?? '');
            if ($name === '' || $value === '') {
                continue;
            }
            $attr = DB::table('attributes')->where('name', $name)->first();
            if (!$attr) continue;
            $av = DB::table('attribute_values')->where('attribute_id', $attr->id)->where('value', $value)->first();
            if (!$av) continue;
            $exists = DB::table('product_attributes')
                ->where('product_id', $ps->product_id)
                ->where('attribute_value_id', $av->id)
                ->exists();
            if (!$exists) {
                DB::table('product_attributes')->insert([
                    'product_id' => $ps->product_id,
                    'attribute_value_id' => $av->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tables dropped in reverse order by other migrations
    }
};
