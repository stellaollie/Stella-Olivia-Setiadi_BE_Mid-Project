<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::insert([
            [
                'member_code' => 'M001',
                'name' => 'Andi Wijaya',
                'email' => 'andi@mail.com',
                'phone' => '081234567890',
                'address' => 'Malang',
                'join_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'member_code' => 'M002',
                'name' => 'Budi Santoso',
                'email' => 'budi@mail.com',
                'phone' => '081298765432',
                'address' => 'Surabaya',
                'join_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
