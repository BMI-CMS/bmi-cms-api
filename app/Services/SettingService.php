<?php

namespace App\Services;

use App\Models\Setting;


class SettingService
{

    public function getSettings(array $filters = [])
    {
        $sortColumns = [
            'property_name' => 'property_name',
            'value' => 'value',
        ];

        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 10);

        $sortColumn = $sortColumns[$sort] ?? 'settings.created_at';

        return Setting::select(['property_name', 'value'])
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'property_name',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'value',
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
            )
            ->get();
    }
}
