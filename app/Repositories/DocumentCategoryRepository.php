<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\DocumentCategory;

class DocumentCategoryRepository extends Repository
{
    public static function model()
    {
        return DocumentCategory::class;
    }
}
