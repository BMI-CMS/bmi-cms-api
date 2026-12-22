<?php

namespace App\Services;

use App\Models\RepossessionApprovalMatrix;
use App\Constants\Company;

class BfcApprovalService
{

    public function getApprovalMatrix(array $filters = [])
    {
        $sortColumns = [
            'np' => 'np',
            'dpd' => 'dpd',
            'unit' => 'unit'
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);
        $sortColumn = $sortColumns[$sort] ?? 'created_at';

        return RepossessionApprovalMatrix::select(['id', 'np', 'dpd', 'unit', 'first_level_approved', 'second_level_approved', 'third_level_approved'])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'np',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'dpd',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'unit',
                        'like',
                        "%{$search}%"
                    );
                });
            })
            ->where('company_id', Company::BFC)
            ->orderBy(
                $sortColumn,
                in_array($direction, ['asc', 'desc'], true)
                    ? $direction
                    : 'desc'
            )
            ->orderBy('id', 'desc')
            ->paginate(
                min(max($perPage, 1), 100),
                ['*'],
                'page',
                max($page, 1)
            );
    }
}
