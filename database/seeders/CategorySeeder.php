<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Tiểu thuyết', 'description' => 'Các tác phẩm văn học tiểu thuyết', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Khoa học', 'description' => 'Sách về khoa học, công nghệ', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kinh doanh', 'description' => 'Sách kỹ năng và quản trị kinh doanh', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Thiếu nhi', 'description' => 'Sách dành cho trẻ em', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
