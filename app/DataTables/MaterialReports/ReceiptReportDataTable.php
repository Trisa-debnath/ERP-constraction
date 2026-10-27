<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class ReceiptReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::Receipts;
    }
}
