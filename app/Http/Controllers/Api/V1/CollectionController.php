<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\CollectionService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\DepositRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function __construct(
        protected CollectionService $collectionService
    ) {}

    public function index(): JsonResponse
    {
        $collectionList = $this->collectionService->getCollections(Auth::user()->username);

        return response()->json([
            'message' => 'Collection accounts retrieved successfully.',
            'data' => $collectionList
        ]);
    }

    public function processCutoff()
    {
        $result = $this->collectionService->processCutoff(Auth::user()->username);

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['code']);
        }

        return response()->json([
            'message' => 'Successfully Saved',
            'data' => $result['data'],
        ]);
    }

    public function cutoffHistory()
    {
        $cutoffHistory = $this->collectionService->cutoffHistory();

        return response()->json([
            'message' => 'Cut off history retrieved successfully.',
            'data' =>  $cutoffHistory
        ]);
    }

    public function deposit(DepositRequest $request)
    {
        $validated = $request->validated();

        $result = $this->collectionService->deposit(Auth::user()->username, Auth::user()->full_name, $validated);

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['code']);
        }

        return response()->json([
            'message' => 'Deposit encoded successfully.',
            'data' =>  $result['data'],
        ]);
    }

    public function testLang(Request $request)
    {
        error_log($request);
        return $request;
    }
}
