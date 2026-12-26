<?php

namespace Database\Seeders;

use App\Models\AppUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppUser::updateOrCreate(
            ['employee_id' => 'kasir'],
            [
                'name' => 'Kasir',
                'password' => '123',
                'role' => 'kasir',
                'branch_id' => '1',
                'is_active' => true,
            ]
        );
    }
}
