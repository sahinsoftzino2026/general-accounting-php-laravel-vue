<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Company;
use App\Models\Currency;
use App\Models\FiscalYear;
use App\Models\OpeningBalance;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoCompanySeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@gmail.com')->first();
        $bdt = Currency::where('code', 'BDT')->first();

        if (! $owner || ! $bdt) {
            return;
        }

        $company = Company::firstOrCreate(
            ['code' => 'GTS'],
            [
                'name' => 'GreenTech Solutions Ltd',
                'currency_id' => $bdt->id,
                'phone' => '+880 1700-000000',
                'email' => 'info@greentech.example.com',
                'country' => 'Bangladesh',
                'district' => 'Dhaka',
                'thana_upazila' => 'Banani',
                'post_code' => '1213',
                'created_by' => $owner->id,
            ],
        );

        $fiscalYear = FiscalYear::firstOrCreate(
            [
                'company_id' => $company->id,
                'name' => 'FY 2026-27',
            ],
            [
                'start_date' => '2026-07-01',
                'end_date' => '2027-06-30',
                'is_active' => true,
                'is_closed' => false,
            ],
        );

        $tree = [
            [
                'name' => 'Asset',
                'code' => '1',
                'gl_code' => '1',
                'type' => 'asset',
                'children' => [
                    [
                        'name' => 'Current Asset',
                        'code' => '100',
                        'gl_code' => '1100',
                        'accounts' => [
                            ['name' => 'Accounts Receivable', 'code' => '1000', 'gl_code' => '11001000', 'debit' => 25000, 'credit' => 0],
                            ['name' => 'Petty Cash', 'code' => '1001', 'gl_code' => '11001001', 'debit' => 0, 'credit' => 0],
                        ],
                    ],
                    [
                        'name' => 'Cash & Bank',
                        'code' => '200',
                        'gl_code' => '1200',
                        'accounts' => [
                            ['name' => 'Cash in Hand', 'code' => '2000', 'gl_code' => '12002000', 'debit' => 50000, 'credit' => 0],
                            ['name' => 'Bank Account', 'code' => '2001', 'gl_code' => '12002001', 'debit' => 150000, 'credit' => 0],
                        ],
                    ],
                    [
                        'name' => 'Fixed Asset',
                        'code' => '300',
                        'gl_code' => '1300',
                        'accounts' => [
                            ['name' => 'Office Equipment', 'code' => '3000', 'gl_code' => '13003000', 'debit' => 0, 'credit' => 0],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Liability',
                'code' => '2',
                'gl_code' => '2',
                'type' => 'liability',
                'children' => [
                    [
                        'name' => 'Current Liability',
                        'code' => '100',
                        'gl_code' => '2100',
                        'accounts' => [
                            ['name' => 'Accounts Payable', 'code' => '1000', 'gl_code' => '21001000', 'debit' => 0, 'credit' => 25000],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Equity',
                'code' => '3',
                'gl_code' => '3',
                'type' => 'equity',
                'children' => [
                    [
                        'name' => 'Owner Equity',
                        'code' => '100',
                        'gl_code' => '3100',
                        'accounts' => [
                            ['name' => 'Share Capital', 'code' => '1000', 'gl_code' => '31001000', 'debit' => 0, 'credit' => 200000],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Income',
                'code' => '4',
                'gl_code' => '4',
                'type' => 'income',
                'children' => [
                    [
                        'name' => 'Operating Income',
                        'code' => '100',
                        'gl_code' => '4100',
                        'accounts' => [
                            ['name' => 'Sales Revenue', 'code' => '1000', 'gl_code' => '41001000', 'debit' => 0, 'credit' => 0],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Expense',
                'code' => '5',
                'gl_code' => '5',
                'type' => 'expense',
                'children' => [
                    [
                        'name' => 'Operating Expense',
                        'code' => '100',
                        'gl_code' => '5100',
                        'accounts' => [
                            ['name' => 'Office Rent', 'code' => '1000', 'gl_code' => '51001000', 'debit' => 0, 'credit' => 0],
                            ['name' => 'Salary Expense', 'code' => '1001', 'gl_code' => '51001001', 'debit' => 0, 'credit' => 0],
                            ['name' => 'Utility Bill', 'code' => '1002', 'gl_code' => '51001002', 'debit' => 0, 'credit' => 0],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($tree as $rootData) {
            $root = Account::firstOrCreate(
                ['company_id' => $company->id, 'gl_code' => $rootData['gl_code']],
                [
                    'parent_id' => null,
                    'name' => $rootData['name'],
                    'code' => $rootData['code'],
                    'type' => $rootData['type'],
                    'is_group' => true,
                    'is_active' => true,
                ],
            );

            foreach ($rootData['children'] as $groupData) {
                $group = Account::firstOrCreate(
                    ['company_id' => $company->id, 'gl_code' => $groupData['gl_code']],
                    [
                        'parent_id' => $root->id,
                        'name' => $groupData['name'],
                        'code' => $groupData['code'],
                        'type' => $rootData['type'],
                        'is_group' => true,
                        'is_active' => true,
                    ],
                );

                foreach ($groupData['accounts'] as $leafData) {
                    $leaf = Account::firstOrCreate(
                        ['company_id' => $company->id, 'gl_code' => $leafData['gl_code']],
                        [
                            'parent_id' => $group->id,
                            'name' => $leafData['name'],
                            'code' => $leafData['code'],
                            'type' => $rootData['type'],
                            'is_group' => false,
                            'is_active' => true,
                        ],
                    );

                    OpeningBalance::firstOrCreate(
                        [
                            'fiscal_year_id' => $fiscalYear->id,
                            'account_id' => $leaf->id,
                        ],
                        [
                            'company_id' => $company->id,
                            'debit' => $leafData['debit'],
                            'credit' => $leafData['credit'],
                        ],
                    );
                }
            }
        }
    }
}
