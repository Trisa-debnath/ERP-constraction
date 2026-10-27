<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\MaterialCategory;

class MaterialCategoryRepository extends Repository
{
    public static function model()
    {
        return MaterialCategory::class;
    }
}
