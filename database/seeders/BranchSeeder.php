<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'branch_code' => 'CBG001',
                'branch_name' => 'Cabang Makassar',
                'address' => 'Makassar, Sulawesi Selatan',
                'phone' => '081234567801',
                'status' => 'aktif',
            ],
            [
                'branch_code' => 'CBG002',
                'branch_name' => 'Cabang Bulukumba',
                'address' => 'Bulukumba, Sulawesi Selatan',
                'phone' => '081234567802',
                'status' => 'aktif',
            ],
            [
                'branch_code' => 'CBG003',
                'branch_name' => 'Cabang Bantaeng',
                'address' => 'Bantaeng, Sulawesi Selatan',
                'phone' => '081234567803',
                'status' => 'aktif',
            ],
            [
                'branch_code' => 'CBG004',
                'branch_name' => 'Cabang Sinjai',
                'address' => 'Sinjai, Sulawesi Selatan',
                'phone' => '081234567804',
                'status' => 'aktif',
            ],
            [
                'branch_code' => 'CBG005',
                'branch_name' => 'Cabang Gowa',
                'address' => 'Gowa, Sulawesi Selatan',
                'phone' => '081234567805',
                'status' => 'nonaktif',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['branch_code' => $branch['branch_code']],
                $branch
            );
        }
    }
}
