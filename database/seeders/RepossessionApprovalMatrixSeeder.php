<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RepossessionApprovalMatrix;

class RepossessionApprovalMatrixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        RepossessionApprovalMatrix::insert([
            [
                'company_id' => 1,
                'np' => 'NP3 & up',
                'dpd' => 'DPD >= 91 AND UP',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'NP2 & up',
                'dpd' => 'DPD >= 61 AND UP',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'NP2 & up',
                'dpd' => 'DPD 1 to 60',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'NP0 and NP1',
                'dpd' => 'DPD 1 and up',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'Regardless',
                'dpd' => 'DPD 0',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'Regardless',
                'dpd' => 'Regardless',
                'unit' => 'Damaged or Cannibalized',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'FDD',
                'dpd' => 'DPD 0',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'Advanced',
                'dpd' => 'DPD 0',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'Lapsed',
                'dpd' => 'Regardless',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 1,
                'np' => 'Non Starter',
                'dpd' => 'Regardless',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 2,
                'np' => 'Regardless',
                'dpd' => 'DPD < 150',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => false,
                'third_level_approved' => false,
            ],
            [
                'company_id' => 2,
                'np' => 'Regardless',
                'dpd' => 'DPD < 150',
                'unit' => 'Damaged or Cannibalized',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 2,
                'np' => 'Regardless',
                'dpd' => 'DPD > 150',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => false,
                'third_level_approved' => false,
            ],
            [
                'company_id' => 2,
                'np' => 'Regardless',
                'dpd' => 'DPD > 150',
                'unit' => 'Damaged or Cannibalized',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 2,
                'np' => 'Non Starter',
                'dpd' => 'Regardless',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => false,
                'third_level_approved' => false,
            ],
            [
                'company_id' => 2,
                'np' => 'Non Starter',
                'dpd' => 'Regardless',
                'unit' => 'Damaged or Cannibalized',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
            [
                'company_id' => 2,
                'np' => 'Lapsed',
                'dpd' => 'Regardless',
                'unit' => 'Good Condition',
                'first_level_approved' => true,
                'second_level_approved' => false,
                'third_level_approved' => false,
            ],
            [
                'company_id' => 2,
                'np' => 'Lapsed',
                'dpd' => 'Regardless',
                'unit' => 'Damaged or Cannibalized',
                'first_level_approved' => true,
                'second_level_approved' => true,
                'third_level_approved' => true,
            ],
        ]);
    }
}
