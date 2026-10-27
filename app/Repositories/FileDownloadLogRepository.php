<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\FileDownloadLog;

class FileDownloadLogRepository extends Repository
{
    public static function model()
    {
        return FileDownloadLog::class;
    }
}
