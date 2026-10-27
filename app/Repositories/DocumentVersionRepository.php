<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\DocumentVersion;

class DocumentVersionRepository extends Repository
{
    public static function model()
    {
        return DocumentVersion::class;
    }
}
