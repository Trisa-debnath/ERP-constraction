<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class MaterialMovementReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::MaterialMovement;
    }
}
