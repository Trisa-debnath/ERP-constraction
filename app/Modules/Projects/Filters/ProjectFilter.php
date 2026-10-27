<?php

namespace App\Modules\Projects\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class ProjectFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->where('project_name', 'like', "%{$value}%")
                ->orWhere('project_code', 'like', "%{$value}%");
        });
    }

    protected function status(Builder $builder, string $value): void
    {
        $builder->where('status', $value);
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
