<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Supplier;

class SupplierRepository extends Repository
{
    public static function model()
    {
        return Supplier::class;
    }
}
