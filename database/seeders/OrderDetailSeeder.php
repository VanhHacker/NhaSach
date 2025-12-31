<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_details')->insert([
            [
                'order_id' => 1,
                'book_id' => 1,
                'quantity' => 1,
                'price' => 89000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 1,
                'book_id' => 3,
                'quantity' => 1,
                'price' => 150000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 2,
                'book_id' => 2,
                'quantity' => 1,
                'price' => 150000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
