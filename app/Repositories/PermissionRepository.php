<?php

namespace App\Repositories;


use App\Models\Permission;
use Abedin\Maker\Repositories\Repository;

class PermissionRepository extends Repository
{
    /**
     * Permission Section
     */
    public static function model()
    {
        return Permission::class;
    }
}
