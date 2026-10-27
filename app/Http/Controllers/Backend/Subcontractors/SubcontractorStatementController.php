<?php

namespace App\Http\Controllers\Backend\Subcontractors;

use App\Http\Controllers\Controller;
use App\Models\SubcontractorContract;
use App\Modules\Subcontractors\Services\SubcontractorStatementService;

class SubcontractorStatementController extends Controller
{
    public function __construct(private readonly SubcontractorStatementService $statementService) {}

    public function index()
    {
        $contracts = SubcontractorContract::query()
            ->with('subcontractor', 'site')
            ->orderByDesc('id')
            ->get()
            ->map(fn (SubcontractorContract $contract) => [
                'contract' => $contract,
                'statement' => $this->statementService->forContract($contract),
            ]);

        return view('admin.subcontractors.statements.index', [
            'rows' => $contracts,
        ]);
    }

    public function show(SubcontractorContract $contract)
    {
        $contract->load(['subcontractor', 'site', 'paymentCertificates', 'retentionLedger.certificate']);

        return view('admin.subcontractors.statements.show', [
            'contract' => $contract,
            'statement' => $this->statementService->forContract($contract),
        ]);
    }
}
