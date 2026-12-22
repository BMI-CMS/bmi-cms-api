<?php

namespace Database\Seeders;

use App\Models\EndorsedApprovalMatrix;
use Illuminate\Database\Seeder;

class EndorsedApprovalMatrixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EndorsedApprovalMatrix::insert([
            [
                'reason' => 'Y account (ECA/LEGAL)',
                'ch' => true,
                'am' => true,
                'rm' => true,
                'gh' => true,
                'ro' => false,
                'arm' => false,
                'rcd_head' => true,
                'eca_officer' => false,
                'legal_officer' => false,
                'cead_head' => false,
            ],
            [
                'reason' => 'SMALL CLAIMS',
                'ch' => true,
                'am' => true,
                'rm' => true,
                'gh' => true,
                'ro' => true,
                'arm' => true,
                'rcd_head' => true,
                'eca_officer' => true,
                'legal_officer' => false,
                'cead_head' => true,
            ],
            [
                'reason' => 'Early Endorsement (For ECA/Legal) (BFC to RCD)',
                'ch' => true,
                'am' => true,
                'rm' => false,
                'gh' => false,
                'ro' => false,
                'arm' => false,
                'rcd_head' => true,
                'eca_officer' => false,
                'legal_officer' => true,
                'cead_head' => false,
            ],
            [
                'reason' => 'ECA',
                'ch' => true,
                'am' => true,
                'rm' => true,
                'gh' => false,
                'ro' => false,
                'arm' => true,
                'rcd_head' => false,
                'eca_officer' => false,
                'legal_officer' => true,
                'cead_head' => true,
            ],
            [
                'reason' => 'Legal',
                'ch' => true,
                'am' => false,
                'rm' => false,
                'gh' => true,
                'ro' => true,
                'arm' => false,
                'rcd_head' => false,
                'eca_officer' => true,
                'legal_officer' => false,
                'cead_head' => false,
            ],
        ]);
    }
}
