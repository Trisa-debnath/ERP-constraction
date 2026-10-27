<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\SubcontractorContract;

class SubcontractorContractRepository extends Repository
{
    public static function model()
    {
        return SubcontractorContract::class;
    }
}
