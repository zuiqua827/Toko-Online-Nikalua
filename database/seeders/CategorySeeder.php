<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Coffee',
            'Non Coffee',
            'Tea',
            'Pastry',
        ])->each(function (string $name): void {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $name.' menu for Nikalua cafe.',
                    'is_active' => true,
                ],
            );
        });
    }
}
