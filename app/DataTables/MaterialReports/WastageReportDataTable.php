<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class WastageReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Wastage;
    }
}
