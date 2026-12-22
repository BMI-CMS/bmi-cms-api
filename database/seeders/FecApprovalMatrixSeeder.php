<?php

namespace Database\Seeders;

use App\Models\FecApprovalMatrix;
use Illuminate\Database\Seeder;

class FecApprovalMatrixSeeder extends Seeder
{
    public function run(): void
    {
        FecApprovalMatrix::create([
            'ch' => true,
            'am' => true,
            'rm' => true
        ]);
    }
}
