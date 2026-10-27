<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Designation;
use Illuminate\Database\Eloquent\Builder;

class DesignationRepository extends Repository
{
    public static function model()
    {
        return Designation::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->with('department');
    }
}
