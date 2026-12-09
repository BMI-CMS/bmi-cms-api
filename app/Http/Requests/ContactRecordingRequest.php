<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRecordingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        $actionTaken = $this->input('action_taken');
        $nextActionTaken = $this->input('next_action_plan');
        $actionField = $this->actionFieldMap();
        $nextActionField = $this->nextActionFieldMap();

        $rules = [
            'account_id' => 'required|integer|min:1',
            // 'customer_name' => 'required|string|max:255',
            // 'account_number' => 'required|string|max:15',
            'outstanding_balance' => 'required|numeric|min:0',
            'current_category' => 'string|max:70',
            'follow_up_mode' => 'required|string|max:30',
            'reason_for_default' => 'required|string|max:50',
            'sub_reason_for_default' => 'string|max:30',
            'action_taken' => 'required|string|max:50',
            'sub_action_taken' => 'string|max:30',
            'next_action_plan' => 'required|string|max:60',
            'remarks' => 'string|max:255',
            'geotagging' => 'required|string|max:255',
            'next_action_date' => 'required|date',
        ];

        foreach ($actionField as $action => $config) {
            $fieldName = $config['field'];

            if ($action === $actionTaken) {
                $rules[$fieldName] = 'required|array';
                $rules = array_merge($rules, $config['rules']);
            } else {
                $rules[$fieldName] = 'prohibited';
            }
        }

        foreach ($nextActionField as $action => $config) {
            $fieldName = $config['field'];

            if ($action === $nextActionTaken) {
                $rules[$fieldName] = 'required|array';
                $rules = array_merge($rules, $config['rules']);
            } else {
                $rules[$fieldName] = 'prohibited';
            }
        }

        return $rules;
    }

    protected function actionFieldMap(): array
    {
        return [
            'OFFER RESTRUCTURING' => [
                'field' => 'for_restructuring',
                'rules' => [
                    'for_restructuring.monthly_amortization' => 'required|numeric|min:0',
                    'for_restructuring.terms' => 'required|string|max:50',
                ],
            ],
            'COLLECTED' => [
                'field' => 'receipt_encoding',
                'rules' => [
                    'receipt_encoding.payment_type' => 'required|string|max:50',
                    'receipt_encoding.ar_number' => 'required|string|max:50',
                    'receipt_encoding.ar_date' => 'required|date',
                    'receipt_encoding.amount' => 'required|numeric|min:0',
                    'receipt_encoding.receipt_image' => [
                        'required',
                        'file',
                        'image',
                        'mimes:jpg,jpeg,png',
                        'max:5120',
                        'dimensions:max_width=6000,max_height=6000',
                    ],
                ],
            ]
        ];
    }
    protected function nextActionFieldMap(): array
    {
        return [
            'PROMISE TO PAY' => [
                'field' => 'promise_to_pay',
                'rules' => [
                    'promise_to_pay.ptp_amount' => 'required|string|max:50',
                    'promise_to_pay.ptp_date' => 'required|date',
                    'promise_to_pay.payment_channel' => 'required|string|max:20'
                ],
            ],
            'FOR REPO' => [
                'field' => 'for_repo',
                'rules' => [
                    'for_repo.customer_capacity' => 'required|string|max:15',
                    'for_repo.unit_condition' => 'required|string|max:30',
                    'for_repo.customer_character' => 'required|string|max:20'
                ],
            ],
            'FOR SUPPORT CC VISIT' => [
                'field' => 'for_support_cc',
                'rules' => [
                    'for_support_cc.new_assigned_id' => 'required|integer|min:1'
                ],
            ]
        ];
    }
}
