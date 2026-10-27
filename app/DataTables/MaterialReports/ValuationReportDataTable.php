<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class ValuationReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Valuation;
    }
}
