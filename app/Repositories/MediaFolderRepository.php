<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\MediaFolder;

class MediaFolderRepository extends Repository
{
    public static function model()
    {
        return MediaFolder::class;
    }
}
