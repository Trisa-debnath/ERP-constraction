<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Attachment;

class AttachmentRepository extends Repository
{
    public static function model()
    {
        return Attachment::class;
    }
}
