<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class SiteMaterialCostReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::SiteMaterialCost;
    }
}
