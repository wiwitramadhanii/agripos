<?php

namespace Database\Seeders;

use App\Models\AppUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        AppUser::updateOrCreate(
            ['employee_id' => 'admin'],
            [
                'name' => 'Admin',
                'password' => '123',
                'role' => 'admin',
                'branch_id' => '1',
                'is_active' => true,
            ]
        );
    }
}
