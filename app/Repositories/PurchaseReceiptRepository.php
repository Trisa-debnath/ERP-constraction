<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\PurchaseReceipt;

class PurchaseReceiptRepository extends Repository
{
    public static function model()
    {
        return PurchaseReceipt::class;
    }
}
