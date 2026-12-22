<?php

namespace App\Services;

use App\Models\FecApprovalMatrix;

class FecApprovalService
{

    public function getApprovalMatrix(array $filters = [])
    {
        $sortColumns = [
            'ch' => 'ch',
            'am' => 'am',
            'rm' => 'rm'
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);
        $sortColumn = $sortColumns[$sort] ?? 'created_at';

        return FecApprovalMatrix::select([
            'id',
            'ch',
            'am',
            'rm'
        ])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'ch',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'am',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'rm',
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
