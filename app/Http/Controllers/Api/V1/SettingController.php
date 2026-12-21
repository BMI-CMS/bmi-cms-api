<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Services\SettingService;
use Throwable;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sort' => [
                'nullable',
                Rule::in([
                    'property_name',
                    'value',
                ]),
            ],
            'direction' => ['nullable', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        error_log('whatttttttttttttttttttttttttttttttttttt');
        try {
            $result = $this->settingService->getSettings($filters);

            return response()->json([
                'success' => true,
                'message' => $result->isEmpty()
                    ? 'No pending restructuring accounts found.'
                    : 'Restructuring accounts retrieved successfully.',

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
                    'column' => $filters['sort'] ?? 'restructuring_date',
                    'direction' => $filters['direction'] ?? 'desc',
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Failed to retrieve restructuring accounts.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve restructuring accounts.',
                'data' => null,
            ], 500);
        }
    }
}
