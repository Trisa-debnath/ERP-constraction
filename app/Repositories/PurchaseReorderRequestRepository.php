<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\PurchaseReorderRequest;

class PurchaseReorderRequestRepository extends Repository
{
    public static function model()
    {
        return PurchaseReorderRequest::class;
    }
}
