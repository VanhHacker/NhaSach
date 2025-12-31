<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('customers')->insert([
            [
                'name' => 'Nguyễn Văn A',
                'email' => 'vana@example.com',
                'phone' => '0905123456',
                'address' => '123 Lê Lợi, TP. HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Trần Thị B',
                'email' => 'thib@example.com',
                'phone' => '0912345678',
                'address' => '456 Nguyễn Huệ, Hà Nội',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
