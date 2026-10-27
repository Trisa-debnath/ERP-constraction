<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class IssueReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Issues;
    }
}
