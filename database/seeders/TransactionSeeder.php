<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
         Transaction::factory()
            ->count(50)
            ->create();

        // Update stok berdasarkan transaksi
        $products = Product::all();

        foreach ($products as $product) {

            $totalSold = Transaction::where('product_id', $product->id)
                ->sum('qty');

            $product->update([
                'stock' => max(0, $product->stock - $totalSold),
            ]);
        }
    }
}