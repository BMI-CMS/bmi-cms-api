<?php

namespace App\Services;

use App\Models\Attestation;
use App\Constants\Company;

class AttestationService
{

    public function getMessages(array $filters = [])
    {
        $sortColumns = [
            'message' => 'message',
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);
        $sortColumn = $sortColumns[$sort] ?? 'created_at';

        return Attestation::select(['id', 'message'])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'message',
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
