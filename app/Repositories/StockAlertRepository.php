<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\StockAlert;

class StockAlertRepository extends Repository
{
    public static function model()
    {
        return StockAlert::class;
    }
}
