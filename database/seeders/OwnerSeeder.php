<?php

namespace Database\Seeders;

use App\Models\AppUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        AppUser::updateOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Owner',
                'password' => '123',
                'role' => 'owner',
                'branch_id' => null,
                'is_active' => true,
            ]
        );
    }
}
