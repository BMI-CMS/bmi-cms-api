<?php

namespace App\Services;

use App\Models\EndorsedApprovalMatrix;
use App\Constants\Company;

class EndorsedApprovalService
{

    public function getApprovalMatrix(array $filters = [])
    {
        $sortColumns = [
            'reason' => 'reason',
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);
        $sortColumn = $sortColumns[$sort] ?? 'created_at';

        return EndorsedApprovalMatrix::select([
            'id',
            'reason',
            'ch',
            'am',
            'rm',
            'gh',
            'ro',
            'arm',
            'rcd_head',
            'eca_officer',
            'legal_officer',
            'cead_head'
        ])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'reason',
                        'like',
                        "%{$search}%"
                    );
                });
            })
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
