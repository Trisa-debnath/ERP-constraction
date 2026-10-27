<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Subcontractor;

class SubcontractorRepository extends Repository
{
    public static function model()
    {
        return Subcontractor::class;
    }
}
