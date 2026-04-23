<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['category' => 'Coffee', 'name' => 'Espresso', 'price' => 18000],
            ['category' => 'Coffee', 'name' => 'Cappuccino', 'price' => 28000],
            ['category' => 'Non Coffee', 'name' => 'Chocolate Latte', 'price' => 30000],
            ['category' => 'Pastry', 'name' => 'Butter Croissant', 'price' => 22000],
        ];

        foreach ($products as $item) {
            $category = Category::query()->where('slug', Str::slug($item['category']))->firstOrFail();

            Product::query()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $category->id,
                    'sku' => 'NIK-'.Str::upper(Str::slug($item['name'], '')),
                    'name' => $item['name'],
                    'description' => $item['name'].' placeholder product for Nikalua.',
                    'price' => $item['price'],
                    'is_available' => true,
                ],
            );
        }
    }
}
