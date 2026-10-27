<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\InventoryTransaction;

class InventoryTransactionRepository extends Repository
{
    public static function model()
    {
        return InventoryTransaction::class;
    }
}
