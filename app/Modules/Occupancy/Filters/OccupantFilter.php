<?php

namespace App\Modules\Occupancy\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class OccupantFilter extends QueryFilter
{
    public function search(Builder $builder, ?string $value): Builder
    {
        if (! filled($value)) {
            return $builder;
        }

        return $builder->where(function (Builder $query) use ($value) {
            $query->where('occupant_code', 'like', "%{$value}%")
                ->orWhere('occupant_name', 'like', "%{$value}%")
                ->orWhere('identity_number', 'like', "%{$value}%")
                ->orWhere('email', 'like', "%{$value}%")
                ->orWhere('contact_number', 'like', "%{$value}%")
                ->orWhere('company_name', 'like', "%{$value}%");
        });
    }

    public function type(Builder $builder, ?string $value): Builder
    {
        return filled($value) ? $builder->where('type', $value) : $builder;
    }

    public function status(Builder $builder, ?string $value): Builder
    {
        return filled($value) ? $builder->where('status', $value) : $builder;
    }

    public function site(Builder $builder, ?string $value): Builder
    {
        return filled($value)
            ? $builder->whereHas('allocations', fn (Builder $query) => $query->where('site_id', $value))
            : $builder;
    }

    public function occupancyState(Builder $builder, ?string $value): Builder
    {
        return match ($value) {
            'active' => $builder->whereHas('allocations', fn (Builder $query) => $query->where('status', 'active')),
            'former' => $builder
                ->whereDoesntHave('allocations', fn (Builder $query) => $query->where('status', 'active'))
                ->whereHas('allocations'),
            'unallocated' => $builder->whereDoesntHave('allocations'),
            default => $builder,
        };
    }
}
