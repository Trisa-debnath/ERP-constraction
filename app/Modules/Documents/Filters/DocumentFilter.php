<?php

namespace App\Modules\Documents\Filters;

use App\Modules\Common\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class DocumentFilter extends QueryFilter
{
    protected function search(Builder $builder, string $value): void
    {
        $builder->where(function (Builder $query) use ($value) {
            $query->where('title', 'like', "%{$value}%")
                ->orWhere('document_number', 'like', "%{$value}%")
                ->orWhereHas('folder', fn (Builder $folderQuery) => $folderQuery->where('name', 'like', "%{$value}%"))
                ->orWhereHas('versions', fn (Builder $versionQuery) => $versionQuery->where('original_name', 'like', "%{$value}%"))
                ->orWhereHas('creator', fn (Builder $creatorQuery) => $creatorQuery->where('name', 'like', "%{$value}%"));
        });
    }

    protected function site(Builder $builder, string $value): void
    {
        $builder->where('site_id', $value);
    }

    protected function folder(Builder $builder, string $value): void
    {
        if ($value === 'root') {
            $builder->whereNull('folder_id');

            return;
        }

        $builder->where('folder_id', $value);
    }

    protected function category(Builder $builder, string $value): void
    {
        $builder->where('category_id', $value);
    }

    protected function creator(Builder $builder, string $value): void
    {
        $builder->where('created_by', $value);
    }

    protected function dateFrom(Builder $builder, string $value): void
    {
        $builder->whereHas('versions', fn (Builder $query) => $query->whereDate('uploaded_at', '>=', $value));
    }

    protected function dateTo(Builder $builder, string $value): void
    {
        $builder->whereHas('versions', fn (Builder $query) => $query->whereDate('uploaded_at', '<=', $value));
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
