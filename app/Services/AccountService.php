<?php

namespace App\Services;

use App\Constants\NextActionPlan;
use App\Constants\ActionTaken;
use App\Models\Account;
use App\Models\ContactRecording;
use App\Models\Restructuring;
use App\Models\ReceiptEncoding;
use App\Models\EarlyEndorsed;
use App\Models\PromiseToPay;
use App\Models\RepossessionRequest;
use App\Models\ReassignmentHistory;
use App\Models\CHValidation;
use App\Models\NoticedAccount;
use App\Helpers\GetDateHelper;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Repositories\ImageRepository;


class AccountService
{
    public function __construct(
        private ImageRepository $imageRepository,
        protected ImageStorageService $imageStorageService
    ) {}

    public function markAsForcePrioritized(int $account_id, string $account_number): array
    {
        $account = Account::where('id', $account_id)
            ->where('account_number', $account_number)
            ->first();

        if (!$account) {
            return [
                'success' => false,
                'message' => 'Account not found.',
                'code' => 404,
            ];
        }

        $account->update([
            'is_force_prioritized' => true,
        ]);

        return [
            'success' => true,
            'data' => [
                'id' => $account->id,
                'account_number' => $account->account_number,
                'is_force_prioritized' => $account->is_force_prioritized,
            ],
        ];
    }
    public function contactRecording(array $data, string $userId)
    {
        $image = null;

        try {

            if ($data["action_taken"] === ActionTaken::COLLECTED) {
                $image = $this->imageStorageService->store($data['receipt_encoding']['receipt_image']);
            }

            DB::beginTransaction();

            $datetime = Carbon::now('Asia/Manila')->format('Y-m-d H:i:s');

            $contactRecording = ContactRecording::create([
                'account_id' => $data["account_id"],
                'current_category' => $data["current_category"] ?? null,
                'follow_up_mode' => $data["follow_up_mode"],
                'action_taken' => $data["action_taken"],
                'sub_action_taken' => $data["sub_action_taken"] ?? null,
                'reason_for_default' => $data["reason_for_default"],
                'sub_reason_for_default' => $data["sub_reason_for_default"] ?? null,
                'next_action_plan' => $data["next_action_plan"],
                'remarks' =>  $data["remarks"] ?? null,
                'geotagging' => $data["geotagging"],
                'recorded_by' => $userId,
                'contact_date' =>  $datetime,
                'next_action_date' => GetDateHelper::nextActionDate($data["action_taken"], $data["next_action_plan"], $data["next_action_date"])
            ]);

            Account::where('id', $data["account_id"])
                ->where('is_contacted', false)
                ->update([
                    'is_contacted' => true
                ]);

            if ($data["action_taken"] === ActionTaken::OFFERRESTRUCTURING) {
                Restructuring::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    'outstanding_balance' => $data["outstanding_balance"],
                    ...$data["for_restructuring"],
                ]);
            } else if ($data["action_taken"] === ActionTaken::COLLECTED) {
                $imageDetails = $this->imageRepository->create([
                    ...$image,
                    'uploaded_by' => $userId,
                ]);

                ReceiptEncoding::create([
                    'payment_type' => $data['receipt_encoding']['payment_type'],
                    'ar_number' => $data['receipt_encoding']['ar_number'],
                    'ar_date' => $data['receipt_encoding']['ar_date'],
                    'amount' => $data['receipt_encoding']['amount'],
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    'receipt_image_id' => $imageDetails->id,
                ]);
            } else if (in_array($data["action_taken"], ActionTaken::EARLYENDORSED)) {
                EarlyEndorsed::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    'reason_of_endorsement' => $data["action_taken"],
                    'remarks' => $data["remarks"] ?? null,
                ]);
            }
            if ($data["next_action_plan"] === NextActionPlan::PROMISETOPAY) {
                PromiseToPay::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    ...$data["promise_to_pay"],
                ]);
            } else if ($data["next_action_plan"] === NextActionPlan::FORREPO) {
                RepossessionRequest::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    ...$data["for_repo"],
                ]);
            } else if ($data["next_action_plan"] === NextActionPlan::FORSUPPORTCC) {
                $account = Account::findOrFail($data["account_id"]);

                $account->update([
                    'assigned_cc_id' => $data["for_support_cc"]["new_assigned_id"]
                ]);

                ReassignmentHistory::create([
                    'account_id' => $data["account_id"],
                    'previous_assigned_id' => $userId,
                    'new_assigned_id' => $data["for_support_cc"]["new_assigned_id"],
                    'assigned_by' => $userId
                ]);
            } else if (in_array($data["next_action_plan"], NextActionPlan::FORNOTICEANDDEMAND)) {
                NoticedAccount::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id,
                    'letter_type' => $contactRecording->id,
                    'reason_for_notice' => $data["next_action_plan"],
                    'remarks' => $data["remarks"] ?? null,
                ]);
            } else if ($data["next_action_plan"] === NextActionPlan::FORCHVALIDATION) {
                CHValidation::create([
                    'account_id' => $data["account_id"],
                    'contact_recording_id' => $contactRecording->id
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => [
                    'id' => $data['account_id'],
                    'contact_recording_id' => $contactRecording->id,
                ],
            ];
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if ($image !== null) {
                try {
                    $this->imageStorageService->delete($image['disk'], $image['path']);
                } catch (\Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            report($e);

            return [
                'success' => false,
                'message' => 'Failed to save contact recording.', // $e->getMessage(), //,
                'code' => 500,
            ];
        }
    }
}
