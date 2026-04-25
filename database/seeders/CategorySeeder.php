<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Coffee',
                'slug'        => 'coffee',
                'icon'        => '☕',
                'description' => 'Kopi premium dari biji pilihan Nusantara — Arabika, Robusta, dan single origin.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Non-Coffee',
                'slug'        => 'non-coffee',
                'icon'        => '🍵',
                'description' => 'Minuman lezat bebas kafein — matcha, teh, cokelat, dan smoothie.',
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Dessert',
                'slug'        => 'dessert',
                'icon'        => '🍰',
                'description' => 'Penutup manis artisanal — cake, pastry, dan pilihan dessert spesial.',
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Makanan',
                'slug'        => 'makanan',
                'icon'        => '🥪',
                'description' => 'Hidangan ringan dan berat untuk menemani minuman favoritmu.',
                'sort_order'  => 4,
            ],
            [
                'name'        => 'Merchandise',
                'slug'        => 'merchandise',
                'icon'        => '🛍️',
                'description' => 'Produk Nikalua yang bisa kamu bawa pulang.',
                'sort_order'  => 5,
            ],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}