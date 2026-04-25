<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'category_id'  => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'name'         => ucwords($name),
            'slug'         => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description'  => fake()->paragraph(),
            'price'        => fake()->numberBetween(15000, 120000),
            'stock'        => fake()->numberBetween(0, 200),
            'is_available' => fake()->boolean(85),
        ];
    }

    public function unavailable(): static
    {
        return $this->state(fn() => ['is_available' => false, 'stock' => 0]);
    }
}