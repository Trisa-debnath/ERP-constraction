<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class AdjustmentReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Adjustments;
    }
}
