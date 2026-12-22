<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Services\BfcApprovalService;
use Throwable;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BfcApprovalController extends Controller
{
    public function __construct(
        protected BfcApprovalService $bfcApprovalService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sort' => [
                'nullable',
                Rule::in([
                    'np',
                    'dpd',
                    'unit',
                    'created_at'
                ]),
            ],
            'direction' => ['nullable', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        try {
            $result = $this->bfcApprovalService->getApprovalMatrix($filters);

            return response()->json([
                'success' => true,
                'message' => $result->isEmpty()
                    ? 'No approval matrix found.'
                    : 'Approval matrix retrieved successfully.',

                'data' => $result->items(),
                'pagination' => [
                    'current_page' => $result->currentPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                    'last_page' => $result->lastPage(),
                    'from' => $result->firstItem(),
                    'to' => $result->lastItem(),
                ],
                'filters' => [
                    'search' => $filters['search'] ?? '',
                ],
                'sort' => [
                    'column' => $filters['sort'] ?? 'created_at',
                    'direction' => $filters['direction'] ?? 'desc',
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Failed to retrieve approval matrix.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve approval matrix',
                'data' => null,
            ], 500);
        }
    }
}
