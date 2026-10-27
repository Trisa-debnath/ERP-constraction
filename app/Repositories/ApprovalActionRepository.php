<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\ApprovalAction;

class ApprovalActionRepository extends Repository
{
    public static function model()
    {
        return ApprovalAction::class;
    }
}
