<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\SiteStore;

class SiteStoreRepository extends Repository
{
    public static function model()
    {
        return SiteStore::class;
    }
}
