<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;

class MaterialLedgerReportDataTable extends AbstractMaterialReportDataTable
{
    protected function type(): MaterialReportType
    {
        return MaterialReportType::MaterialLedger;
    }
}
