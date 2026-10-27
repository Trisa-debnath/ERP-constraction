<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class StockReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Stock;
    }
}
