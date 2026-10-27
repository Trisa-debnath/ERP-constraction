<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\ApprovalWorkflow;

class ApprovalWorkflowRepository extends Repository
{
    public static function model()
    {
        return ApprovalWorkflow::class;
    }
}
