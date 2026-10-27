<?php

namespace App\Modules\Attendance\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class AttendanceRecordFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->whereHas('employee', function (Builder $employeeQuery) use ($value) {
                $employeeQuery->where('name', 'like', "%{$value}%")
                    ->orWhere('employee_number', 'like', "%{$value}%");
            })->orWhereHas('site', function (Builder $siteQuery) use ($value) {
                $siteQuery->where('site_name', 'like', "%{$value}%")
                    ->orWhere('site_code', 'like', "%{$value}%");
            });
        });
    }

    protected function site(Builder $builder, string $value): void
    {
        $builder->where('site_id', $value);
    }

    protected function employee(Builder $builder, string $value): void
    {
        $builder->where('employee_id', $value);
    }

    protected function shift(Builder $builder, string $value): void
    {
        $builder->where('shift_id', $value);
    }

    protected function status(Builder $builder, string $value): void
    {
        $builder->where('status', $value);
    }

    protected function source(Builder $builder, string $value): void
    {
        $builder->where('source', $value);
    }

    protected function dateFrom(Builder $builder, string $value): void
    {
        $builder->whereDate('attendance_date', '>=', $value);
    }

    protected function dateTo(Builder $builder, string $value): void
    {
        $builder->whereDate('attendance_date', '<=', $value);
    }
}
