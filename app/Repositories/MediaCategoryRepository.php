<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\MediaCategory;

class MediaCategoryRepository extends Repository
{
    public static function model()
    {
        return MediaCategory::class;
    }
}
