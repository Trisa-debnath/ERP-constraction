<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\ApprovalRequest;

class ApprovalRequestRepository extends Repository
{
    public static function model()
    {
        return ApprovalRequest::class;
    }
}
