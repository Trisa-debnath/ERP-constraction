<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\SiteMaterialStock;

class SiteMaterialStockRepository extends Repository
{
    public static function model()
    {
        return SiteMaterialStock::class;
    }
}
