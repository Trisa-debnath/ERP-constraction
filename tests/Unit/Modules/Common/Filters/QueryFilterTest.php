<?php

use App\Modules\Common\Documents\DocumentSequence;
use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

it('applies only implemented and non-empty filters to a builder', function () {
    $filter = new class(['type' => 'purchase_request', 'scope' => 'site-1', 'ignored' => 'value', 'empty' => '']) extends QueryFilter
    {
        protected function type(Builder $builder, mixed $value): void
        {
            $builder->where('type', $value);
        }

        protected function scope(Builder $builder, mixed $value): void
        {
            $builder->where('scope', $value);
        }
    };

    $query = $filter->apply(DocumentSequence::query());

    expect($query->getQuery()->wheres)->toHaveCount(2)
        ->and($query->getBindings())->toBe(['purchase_request', 'site-1']);
});
