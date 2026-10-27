<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\StockAdjustment;

class StockAdjustmentRepository extends Repository
{
    public static function model()
    {
        return StockAdjustment::class;
    }
}
