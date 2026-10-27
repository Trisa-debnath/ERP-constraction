<?php

namespace App\Modules\Sites\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class SiteFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->where('site_name', 'like', "%{$value}%")
                ->orWhere('site_code', 'like', "%{$value}%")
                ->orWhere('site_address', 'like', "%{$value}%");
        });
    }

    protected function status(Builder $builder, string $value): void
    {
        $builder->where('status', $value);
    }

    protected function project(Builder $builder, string $value): void
    {
        $builder->where('project_id', $value);
    }

    protected function active(Builder $builder, string $value): void
    {
        if ($value === '1' || $value === '0') {
            $builder->where('is_active', $value === '1');
        }
    }

    protected function archived(Builder $builder, string $value): void
    {
        if ($value === 'yes') {
            $builder->whereNotNull('archived_at');
        }

        if ($value === 'no') {
            $builder->whereNull('archived_at');
        }
    }
}
