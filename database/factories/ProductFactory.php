<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'sku' => 'SKU-' . $this->faker->unique()->numberBetween(1000, 9999),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'low_stock_threshold' => 10,
            'is_active' => true,
            'category_id' => Category::factory(),
            'vendor_id' => User::factory(),
            'attributes' => json_encode([
                'weight' => $this->faker->randomFloat(2, 0.1, 10),
                'dimensions' => [
                    'length' => $this->faker->randomFloat(2, 1, 50),
                    'width' => $this->faker->randomFloat(2, 1, 50),
                    'height' => $this->faker->randomFloat(2, 1, 50),
                ],
            ]),
        ];
    }

    /**
     * Indicate that the product is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the product has low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 5,
            'low_stock_threshold' => 10,
        ]);
    }

    /**
     * Indicate that the product is out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }
}