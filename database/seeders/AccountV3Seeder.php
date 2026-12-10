<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class AccountV3Seeder extends Seeder
{
    private const TERMS_IN_MONTHS = [12, 18, 24, 36];

    private const DOWNPAYMENT_RATE = 0.20;

    private const FLAT_ANNUAL_RATE = 0.20;

    private const MOTORCYCLES = [
        'Honda' => [
            'Beat' => 71900.00,
            'Click 125' => 79900.00,
            'Click 160' => 112900.00,
            'TMX 125' => 61900.00,
            'XRM 125' => 74900.00,
            'ADV 160' => 165900.00,
            'PCX 160' => 149900.00,
        ],
        'Yamaha' => [
            'Mio i 125' => 76900.00,
            'Mio Gear' => 79900.00,
            'Aerox 155' => 133900.00,
            'NMAX 155' => 144900.00,
            'Sniper 155' => 118900.00,
            'XSR 155' => 149900.00,
        ],
        'Suzuki' => [
            'Smash 115' => 58900.00,
            'Skydrive 125' => 75900.00,
            'Raider R150' => 107900.00,
            'Burgman Street 125' => 99900.00,
        ],
        'Kawasaki' => [
            'CT100' => 56900.00,
            'Barako 175' => 95900.00,
            'Rouser NS200' => 149900.00,
            'Ninja 400' => 389000.00,
        ],
    ];

    private const PSGC = [
        'MUNTINLUPA' => [
            'Alabang' => '1380800001',
            'Bayanan' => '1380800002',
            'Buli' => '1380800003',
            'Cupang' => '1380800004',
            'Poblacion' => '1380800005',
            'Putatan' => '1380800006',
            'Sucat' => '1380800007',
            'Tunasan' => '1380800008',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $level1 = $this->users(1);

        $today = Carbon::today();

        $dueToday = $today->copy();
        $dueTommorrow = $today->copy()->addDays(1);
        $dueNextWeek = $today->copy()->addDays(7);
        // $dueEarlierThisMonth = $today->copy()->startOfMonth();
        // $dueLaterThisMonth = $today->copy()->endOfMonth()->startOfDay();
        // $dueLastMonth = $today->copy()->subMonthNoOverflow()->startOfMonth()->addDays(9);
        // $dueNextMonth = $today->copy()->addMonthNoOverflow()->startOfMonth()->addDays(4);

        foreach ($level1 as $user) {
            $this->buildCCVisitPlan(
                $user[0],
                $user[1],
                $today,
                $dueToday,
                $dueTommorrow,
                $dueNextWeek
                // $dueEarlierThisMonth,
                // $dueLaterThisMonth,
                // $dueLastMonth,
                // $dueNextMonth,
            );
        }
    }

    private function buildCCVisitPlan(
        string $collectorid,
        string $collectorname,
        Carbon $today,
        Carbon $dueToday,
        Carbon $dueTommorrow,
        Carbon $dueNextWeek
        // Carbon $dueEarlierThisMonth,
        // Carbon $dueLaterThisMonth,
        // Carbon $dueLastMonth,
        // Carbon $dueNextMonth,
    ) {

        $level2 = $this->users(2);
        $level3 = $this->users(3);
        $level4 = $this->users(4);

        $noContactRecording = $this->getNoContactRecording($dueToday, $dueTommorrow, $dueNextWeek);
        // $verlappingConditions = $this->getOverlappingConditions($dueToday);
        // $notCoveredByAnyRule = $this->getNotCoveredByAnyRule($dueToday);
        // $scheduledByDueDate = $this->getScheduledByDueDate(
        //     $dueEarlierThisMonth,
        //     $dueLaterThisMonth,
        //     $dueNextMonth,
        //     $dueLastMonth
        // );
        // $noPaymentsBeyondNP3 = $this->getNoPaymentsBeyondNP3($dueToday);
        // $withContactRecording = $this->getWithContactRecording($dueEarlierThisMonth);
        // $currentCategory = $this->getCurrentCategory($dueEarlierThisMonth);
        // $precendenceWithDueNextActionPlan = $this->getPrecendenceWithDueNextActionPlan($dueEarlierThisMonth);
        // $multipleRecordings = $this->getMultipleRecordings($dueEarlierThisMonth, $dueLastMonth);
        // $outOfScope = $this->getOutOfScope($dueEarlierThisMonth);

        $accounts = [
            ...$noContactRecording,
            // ...$verlappingConditions,
            // ...$notCoveredByAnyRule,
            // ...$scheduledByDueDate,
            // ...$noPaymentsBeyondNP3,
            // ...$withContactRecording,
            // ...$currentCategory,
            // ...$precendenceWithDueNextActionPlan,
            // ...$multipleRecordings,
            // ...$outOfScope,
        ];

        $level2 = $this->pick($level2);
        $level3 = $this->pick($level3);
        $level4 = $this->pick($level4);

        foreach ($accounts as $index => [$dpdBucket, $nonPayments, $paymentStatus, $isForcePrioritized, $dueDate]) {
            $accountAttributes = $this->buildAccountAttributes(
                $index,
                $today,
                $dpdBucket,
                $nonPayments,
                $paymentStatus,
                $isForcePrioritized,
                $dueDate,
                $collectorid,
                $collectorname,
                $level2[0],
                $level2[1],
                $level3[0],
                $level3[1],
                $level4[0],
                $level4[1]
            );

            $this->upsert($accountAttributes);
        }
    }

    private function buildAccountAttributes(
        int $index,
        Carbon $today,
        string $dpdBucket,
        string $nonPayments,
        string $paymentStatus,
        bool $isForcePrioritized,
        Carbon $dueDate,
        string $level1id,
        string $level1name,
        string $level2id,
        string $level2name,
        string $level3id,
        string $level3name,
        string $level4id,
        string $level4name,
    ) {

        $accountNumber = $this->getAccountNumber($level1id, $index);
        $monthsUnpaid = $this->monthsUnpaid($nonPayments);

        // Unit
        $brand = fake()->randomElement(array_keys(self::MOTORCYCLES));
        $model = fake()->randomElement(array_keys(self::MOTORCYCLES[$brand]));
        $srp = self::MOTORCYCLES[$brand][$model];

        // Loan terms
        $term = fake()->randomElement(self::TERMS_IN_MONTHS);
        $financed = $srp * (1 - self::DOWNPAYMENT_RATE);
        $totalPayable = $financed * (1 + self::FLAT_ANNUAL_RATE * $term / 12);
        $monthlyAmortization = round($totalPayable / $term, 2);
        $outstandingBalance = $monthlyAmortization * 12;

        $barangay = fake()->randomElement(array_keys(self::PSGC['MUNTINLUPA']));

        return [
            'account_number' => $accountNumber,
            // 'customer_id' => 130000000 + $index,
            // 'cust_code' => 130000000 + $index + 2,
            'customer_name' => $this->fakeCustomerName($accountNumber),
            'monthly_amortization' => $monthlyAmortization,
            'last_payment_date' => $today->copy()->subMonthsNoOverflow($monthsUnpaid)->subDays(5)->toDateString(),
            'due_date' => $dueDate,
            'payment_status' => $paymentStatus,
            'payment_history' => 'LAST PAID 1 MONTH AGO',
            // 'days_past_due' => $dpd,
            'dpd_bucket' => $dpdBucket,
            // 'no_of_non_payments' => $missed,
            // 'payment_status' => $dpd === 0 ? 'CURRENT' : 'PAST DUE',
            'soa_balance' => $outstandingBalance,
            'total_due_balance' => $monthlyAmortization * $monthsUnpaid,
            'past_due_balance' => $monthlyAmortization * $monthsUnpaid,
            'outstanding_balance' => $outstandingBalance,
            'asset' => $brand . ' - ' . $model,
            'psgc_code' => $this->getRandomPSGCByUser($level1id),
            'assigned_collector_id' => $level1id,
            'collector_name' => $level1name,
            'assigned_supervisor_id' => $level2id,
            'supervisor_name' => $level2name,
            'assigned_manager_id' => $level3id,
            'manager_name' => $level3name,
            'assigned_executive_id' => $level4id,
            'executive_name' => $level4name,
            // 'last_payment_amount' => $monthlyAmortization,
            'is_force_prioritized' => $isForcePrioritized,
            'is_contacted' => $this->getIsContacted(),
            'pre_qualified_for_restructuring' => random_int(1, 5) === 1 ?? true,
            'send_date' => null,
        ];
    }

    private function users(int $roleId): array
    {
        if ($roleId === 1) {
            return [
                ['0000002', "Juan Miguel Santos Reyes"],
                ['0000003', "Maria Angela Cruz Mendoza",],
                ['0000004', "Mark Anthony Garcia Villanueva",]
            ];
        } else if ($roleId === 2) {
            return [
                ['0000005', "James Patrick Ramos Dela Cruz",],

            ];
        } else if ($roleId === 3) {
            return [
                ['0000008', "Patricia Anne Torres Rivera",],
                ['0000009', "Christian Paul Gomez Castillo",],
                ['0000010', "Christine Joy Aquino Fernandez",]
            ];
        } else {
            return [
                ['0000011', "Daniel Joseph Gonzales Mercado",],
                ['0000012', "Sarah Jane Navarro Morales",],
                ['0000013', "Adrian Matthew Lopez Rodriguez",]
            ];
        }
    }

    private function pick(array $users): array
    {
        return fake()->randomElement($users);
    }

    private function getAccountNumber(string $assignedCC, int $index)
    {
        $assignedCCIndex = $assignedCC < 10 ? '0' . $assignedCC : $assignedCC;
        $accountIndex = $index < 10 ? '0' . $index : $index;

        return '7' . $assignedCCIndex . $accountIndex;
    }

    private function upsert(array $attributes): void
    {
        $account = Account::withTrashed()->updateOrCreate(
            ['account_number' => $attributes['account_number']],
            $attributes,
        );

        if ($account->trashed()) {
            $account->restore();
        }
    }

    private function fakeCustomerName(string $accountNumber): string
    {
        $faker = fake('en_PH');
        $faker->seed((int) $accountNumber);

        return $faker->firstName() . ' ' . $faker->lastName();
    }

    private function monthsUnpaid(string $nonPayments): int
    {
        return preg_match('/LAST PAID (\d+) MONTHS? AGO/', $nonPayments, $matches) ? (int) $matches[1] : 0;
    }

    private function getNoContactRecording(Carbon $dueToday1, Carbon $dueToday2, Carbon $dueToday3)
    {
        return [
            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday1],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],


            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday1],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday1],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday1],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday1],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday2],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday2],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday2],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday2],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday2],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday3],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday3],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],

            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 61-90', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueToday3],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueToday3],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday3],
        ];
    }

    private function getOverlappingConditions(Carbon $dueToday)
    {
        return [
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', true, $dueToday],
            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', true, $dueToday],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', true, $dueToday],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'FIRST DUE DATE', false, $dueToday],
            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'NON-STARTER', false, $dueToday],
            ['DPD 1-30', 'UPDATED', 'WITH PAYMENT', false, $dueToday],
        ];
    }

    private function getNotCoveredByAnyRule(Carbon $dueToday)
    {
        return [
            ['DPD 121-150', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 181-210', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD MORE THAN 360', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 61-90', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 91-120', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 31-60', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 0', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueToday],
        ];
    }

    private function getScheduledByDueDate(Carbon $dueEarlierThisMonth, Carbon $dueLaterThisMonth, Carbon $dueNextMonth, Carbon $dueLastMonth)
    {
        return [
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueLaterThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueLastMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueNextMonth],
        ];
    }

    private function getNoPaymentsBeyondNP3(Carbon $dueToday)
    {
        return [
            // ===== A. Non-payments beyond NP3 =====
            ['DPD 91-120', 'LAST PAID 4 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 61-90', 'LAST PAID 5 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
            ['DPD 121-150', 'LAST PAID 6 MONTHS AGO', 'WITH PAYMENT', false, $dueToday],
        ];
    }

    private function getWithContactRecording(Carbon $dueEarlierThisMonth)
    {
        return [
            // ===== B. WITH CONTACT RECORDING — due next action plans =====
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
        ];
    }

    private function getCurrentCategory(Carbon $dueEarlierThisMonth)
    {
        return [
            // ===== B. Fallback to current_category =====
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 0', 'UPDATED', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'NON-STARTER', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
        ];
    }

    private function getPrecendenceWithDueNextActionPlan(Carbon $dueEarlierThisMonth)
    {
        return [
            // ===== B. Precedence with a due next action plan =====
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', true, $dueEarlierThisMonth],
            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'UPDATED', 'FIRST DUE DATE', false, $dueEarlierThisMonth],
            ['DPD 91-120', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', true, $dueEarlierThisMonth],
        ];
    }

    private function getMultipleRecordings(Carbon $dueEarlierThisMonth, Carbon $dueLastMonth)
    {
        return [
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueLastMonth]
        ];
    }

    private function getOutOfScope(Carbon $dueEarlierThisMonth)
    {
        return [
            // ===== B. Out-of-scope / unlisted next action plans =====
            ['DPD 61-90', 'LAST PAID 2 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 121-150', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 151-180', 'LAST PAID 3 MONTHS AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 1-30', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
            ['DPD 31-60', 'LAST PAID 1 MONTH AGO', 'WITH PAYMENT', false, $dueEarlierThisMonth],
        ];
    }

    private function getRandomPSGCByUser(string $id): string
    {
        $psgc_code = [
            '0000002' => [
                '1380800003',
                '1380800004',
                '1380800005',
            ],
            '0000003' => [
                '1380800006',
                '1380800007',
                '1380800008',
            ],
            '0000004' => [
                '1380800009',
                '1380800010',
                '1380800011',
            ]
        ];

        return fake()->randomElement($psgc_code[$id]);
    }

    private function getIsContacted(): string
    {
        $contacted = [0, 1];

        return fake()->randomElement($contacted);
    }
}
