<?php

namespace App\Modules\HR\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class EmployeeFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->where('name', 'like', "%{$value}%")
                ->orWhere('employee_number', 'like', "%{$value}%")
                ->orWhere('email', 'like', "%{$value}%")
                ->orWhere('phone', 'like', "%{$value}%");
        });
    }

    protected function department(Builder $builder, string $value): void
    {
        $builder->where('department_id', $value);
    }

    protected function designation(Builder $builder, string $value): void
    {
        $builder->where('designation_id', $value);
    }

    protected function site(Builder $builder, string $value): void
    {
        $builder->where('assigned_site_id', $value);
    }

    protected function status(Builder $builder, string $value): void
    {
        $builder->where('status', $value);
    }
}
