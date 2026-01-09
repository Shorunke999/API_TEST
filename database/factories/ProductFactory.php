<?php

namespace Database\Factories;

use App\Models\Currency;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 50, 1000),
            'currency_id' => Currency::inRandomOrder()->first()->id,
            'tax_cost' => $this->faker->randomFloat(2, 5, 100),
            'manufacturing_cost' => $this->faker->randomFloat(2, 20, 500),
        ];
    }
}
