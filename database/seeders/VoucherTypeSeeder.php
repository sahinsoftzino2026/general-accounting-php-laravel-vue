<?php

namespace Database\Seeders;

use App\Models\VoucherType;
use Illuminate\Database\Seeder;

class VoucherTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Debit Voucher',
                'code' => 'DV',
                'is_active' => true,
            ],
            [
                'name' => 'Credit Voucher',
                'code' => 'CV',
                'is_active' => true,
            ],
            [
                'name' => 'Journal Voucher',
                'code' => 'JV',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            VoucherType::firstOrCreate(
                ['code' => $type['code']],
                $type,
            );
        }
    }
}
