<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Department;

class DepartmentRepository extends Repository
{
    public static function model()
    {
        return Department::class;
    }
}
