<?php

namespace App\Modules\HR\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class DesignationFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->where('name', 'like', "%{$value}%")
                ->orWhere('code', 'like', "%{$value}%");
        });
    }

    protected function department(Builder $builder, string $value): void
    {
        $builder->where('department_id', $value);
    }

    protected function status(Builder $builder, string $value): void
    {
        $builder->where('status', $value);
    }
}
