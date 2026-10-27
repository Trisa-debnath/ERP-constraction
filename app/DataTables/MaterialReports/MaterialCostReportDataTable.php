<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class MaterialCostReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::MaterialCost;
    }
}
