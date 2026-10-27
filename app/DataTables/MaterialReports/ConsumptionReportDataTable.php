<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class ConsumptionReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Consumption;
    }
}
