<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\EquipmentCategory;

class EquipmentCategoryRepository extends Repository
{
    public static function model()
    {
        return EquipmentCategory::class;
    }
}
