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
            // ── Kopi ───────────────────────────────────────────────────
            [
                'category' => 'kopi',
                'name'     => 'Kopi Susu Nikalua',
                'desc'     => 'Signature kopi susu kami dengan perpaduan espresso double shot, susu segar, dan sentuhan karamel yang khas. Favorit sepanjang masa!',
                'price'    => 32000, 'stock' => 100,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Espresso',
                'desc'     => 'Espresso murni diseduh dari biji robusta Flores pilihan. Kuat, pekat, dan aromatik sempurna.',
                'price'    => 25000, 'stock' => 100,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Cappuccino',
                'desc'     => 'Espresso dengan busa susu lembut dan taburan bubuk coklat. Tekstur creamy yang sempurna.',
                'price'    => 35000, 'stock' => 100,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Americano',
                'desc'     => 'Espresso dicampur air panas menghasilkan kopi yang lebih ringan namun tetap kaya rasa.',
                'price'    => 28000, 'stock' => 100,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Caramel Latte',
                'desc'     => 'Latte premium dengan saus karamel homemade yang manis dan creamy. Minuman yang menenangkan.',
                'price'    => 42000, 'stock' => 80,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Cold Brew Nikalua',
                'desc'     => 'Kopi direndam 18 jam dalam air dingin menghasilkan cita rasa smooth tanpa rasa asam.',
                'price'    => 45000, 'stock' => 60,
                'best_seller' => false, 'is_new' => true,
            ],
            [
                'category' => 'kopi',
                'name'     => 'Dalgona Coffee',
                'desc'     => 'Foam kopi whipped yang tebal di atas susu dingin. Instagramable dan lezat!',
                'price'    => 38000, 'stock' => 70,
                'best_seller' => false, 'is_new' => true,
            ],

            // ── Non-Kopi ────────────────────────────────────────────────
            [
                'category' => 'non-kopi',
                'name'     => 'Matcha Latte',
                'desc'     => 'Matcha premium grade ceremonial dari Uji, Jepang. Earthy, creamy, dan menyegarkan.',
                'price'    => 42000, 'stock' => 80,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'non-kopi',
                'name'     => 'Teh Tarik Susu',
                'desc'     => 'Teh hitam Ceylon dengan susu kental manis yang ditarik berulang kali menghasilkan busa lembut.',
                'price'    => 25000, 'stock' => 100,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'non-kopi',
                'name'     => 'Coklat Panas',
                'desc'     => 'Dark chocolate Belgium 70% dilelehkan dengan susu segar. Hangat dan memanjakan.',
                'price'    => 35000, 'stock' => 80,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'non-kopi',
                'name'     => 'Brown Sugar Milk Tea',
                'desc'     => 'Teh susu dengan gula aren yang dikaramelisasi menghasilkan pola tiger stripe yang menawan.',
                'price'    => 38000, 'stock' => 90,
                'best_seller' => true, 'is_new' => true,
            ],
            [
                'category' => 'non-kopi',
                'name'     => 'Strawberry Yakult',
                'desc'     => 'Perpaduan segar stroberi asli dengan yakult dan soda. Menyegarkan dan unik!',
                'price'    => 32000, 'stock' => 70,
                'best_seller' => false, 'is_new' => true,
            ],

            // ── Makanan Berat ────────────────────────────────────────────
            [
                'category' => 'makanan-berat',
                'name'     => 'Nasi Goreng Cafe Nikalua',
                'desc'     => 'Nasi goreng spesial dengan bumbu rahasia, telur ceplok, ayam suwir, dan kerupuk udang.',
                'price'    => 48000, 'stock' => 50,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'makanan-berat',
                'name'     => 'Pasta Aglio Olio',
                'desc'     => 'Spaghetti al dente dengan bawang putih, cabai, olive oil extra virgin, dan taburan parsley segar.',
                'price'    => 58000, 'stock' => 40,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'makanan-berat',
                'name'     => 'Sandwich Club Nikalua',
                'desc'     => 'Triple-decker sandwich dengan ayam panggang, telur dadar, selada, tomat, dan saus spesial.',
                'price'    => 52000, 'stock' => 45,
                'best_seller' => false, 'is_new' => true,
            ],

            // ── Camilan ──────────────────────────────────────────────────
            [
                'category' => 'camilan',
                'name'     => 'Croissant Butter',
                'desc'     => 'Croissant berlapis-lapis dengan mentega premium. Renyah di luar, lembut di dalam.',
                'price'    => 28000, 'stock' => 60,
                'best_seller' => false, 'is_new' => false,
            ],
            [
                'category' => 'camilan',
                'name'     => 'Banana Bread Slice',
                'desc'     => 'Roti pisang panggang dengan pisang Cavendish matang sempurna. Lembab, wangi, dan mengenyangkan.',
                'price'    => 32000, 'stock' => 50,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'camilan',
                'name'     => 'Waffle Nikalua',
                'desc'     => 'Waffle crispy dengan topping butter dan maple syrup. Tersedia juga dengan topping ice cream!',
                'price'    => 45000, 'stock' => 40,
                'best_seller' => false, 'is_new' => true,
            ],

            // ── Dessert ──────────────────────────────────────────────────
            [
                'category' => 'dessert',
                'name'     => 'Tiramisu Classic',
                'desc'     => 'Tiramisu autentik Italia dengan lapisan mascarpone lembut, ladyfinger espresso, dan bubuk kakao.',
                'price'    => 52000, 'stock' => 30,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'dessert',
                'name'     => 'New York Cheesecake',
                'desc'     => 'Cheesecake krim keju Philadelphia dengan base graham cracker dan topping blueberry compote.',
                'price'    => 48000, 'stock' => 30,
                'best_seller' => true, 'is_new' => false,
            ],
            [
                'category' => 'dessert',
                'name'     => 'Matcha Panna Cotta',
                'desc'     => 'Panna cotta berbasis matcha dengan coulis stroberi. Dessert premium yang elegan.',
                'price'    => 42000, 'stock' => 25,
                'best_seller' => false, 'is_new' => true,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category'])->first();

            if (! $category) {
                $this->command->warn("Category '{$item['category']}' not found, skipping.");
                continue;
            }

            Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id'    => $category->id,
                    'name'           => $item['name'],
                    'slug'           => Str::slug($item['name']),
                    'description'    => $item['desc'],
                    'price'          => $item['price'],
                    'stock'          => $item['stock'],
                    'is_available'   => true,
                    'is_best_seller' => $item['best_seller'],
                    'is_new'         => $item['is_new'],
                ]
            );
        }

        $this->command->info('✅ Product seeder completed: ' . count($products) . ' products.');
    }
}