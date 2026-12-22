<?php

namespace Database\Seeders;

use App\Models\Attestation;
use Illuminate\Database\Seeder;

class AttestationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Attestation::create([
            "message" => "I have personally conducted the field visitations of allocated list of customer in accordance with the approved policies and procedures of the Company. I have personally prepared this electronic report of field visitation result, which I have read and fully understood.
            The information/details herein stated are the results of my actual field verifications, thus they are true and correct of my own personal knowledge. I further attest under the penalties of law and the Company's Policies that the information/details provided herin are free of misstatement and/or  misrepresentation. I fully understand that any misstatement or misrepresentation herein shall be sufficient cause/ground for me to be subjected to disciplinary action in accordance with Company's Code of Conduct and Discipline and for which I may face the sanction of Suspension or even Dismissal from employment, without prejudice to criminal prosectution or action for damages as may be warranted.
            My LOG-IN in my device using my credentials certifies that I am attesting to the truth and accuracy of this report in LOG/CMS
            "
        ]);
    }
}
