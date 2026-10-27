<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Material;

class MaterialRepository extends Repository
{
    public static function model()
    {
        return Material::class;
    }
}
