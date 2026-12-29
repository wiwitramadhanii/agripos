<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BranchSeeder::class,
            OwnerSeeder::class,
            AdminSeeder::class,
            KasirSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            StockSeeder::class,
            PurchaseSeeder::class,
        ]);
    }
}
