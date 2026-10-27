<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class TransferReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Transfers;
    }
}
