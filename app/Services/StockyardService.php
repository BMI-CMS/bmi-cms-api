<?php

namespace App\Services;

use App\Models\Stockyard;


class StockyardService
{

    public function getStockyards(array $filters = [])
    {
        $sortColumns = [
            'stockyard_id' => 'stockyard_id',
            'stockyard_name' => 'stockyard_name',
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);

        $sortColumn = $sortColumns[$sort] ?? 'created_at';

        return Stockyard::select(['id', 'stockyard_id', 'stockyard_name', 'updated_at'])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'stockyard_id',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'stockyard_name',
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
