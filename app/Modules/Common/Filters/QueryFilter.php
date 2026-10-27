<?php

namespace App\Modules\Common\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class QueryFilter
{
    /**
     * @param  array<string, mixed>|Request  $input
     */
    public function __construct(protected array|Request $input) {}

    public function apply(Builder $builder): Builder
    {
        foreach ($this->filters() as $name => $value) {
            $method = Str::camel($name);

            if (! method_exists($this, $method)) {
                continue;
            }

            $this->{$method}($builder, $value);
        }

        return $builder;
    }

    /**
     * @return array<string, mixed>
     */
    protected function filters(): array
    {
        $filters = $this->input instanceof Request
            ? $this->input->query()
            : $this->input;

        return array_filter(
            $filters,
            fn (mixed $value): bool => ! in_array($value, [null, '', []], true),
        );
    }
}
