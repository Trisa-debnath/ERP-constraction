<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\UnitOfMeasure;

class UnitOfMeasureRepository extends Repository
{
    public static function model()
    {
        return UnitOfMeasure::class;
    }
}
