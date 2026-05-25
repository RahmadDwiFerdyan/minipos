<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $product = Product::inRandomOrder()->first();

        $qty = fake()->numberBetween(1, 5);

        return [
            'customer_id' => Customer::inRandomOrder()->first()->id,
            'product_id' => $product->id,
            'qty' => $qty,
            'total_price' => $product->price * $qty,
            'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}