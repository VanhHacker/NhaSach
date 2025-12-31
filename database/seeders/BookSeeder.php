<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Đắc Nhân Tâm',
                'author' => 'Dale Carnegie',
                'price' => 89000,
                'quantity' => 50,
                'image' => 'books/dacnhantam.jpg',
                'description' => 'Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử.',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Harry Potter và Hòn đá phù thủy',
                'author' => 'J.K. Rowling',
                'price' => 150000,
                'quantity' => 30,
                'image' => 'books/harrypotter1.jpg',
                'description' => 'Tập đầu tiên trong loạt truyện nổi tiếng Harry Potter.',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Vũ trụ trong vỏ hạt dẻ',
                'author' => 'Stephen Hawking',
                'price' => 130000,
                'quantity' => 20,
                'image' => 'books/vutruvohatde.jpg',
                'description' => 'Khám phá vũ trụ qua góc nhìn của nhà vật lý thiên tài.',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
