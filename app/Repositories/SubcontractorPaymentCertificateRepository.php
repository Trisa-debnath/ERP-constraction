<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\SubcontractorPaymentCertificate;

class SubcontractorPaymentCertificateRepository extends Repository
{
    public static function model()
    {
        return SubcontractorPaymentCertificate::class;
    }
}
