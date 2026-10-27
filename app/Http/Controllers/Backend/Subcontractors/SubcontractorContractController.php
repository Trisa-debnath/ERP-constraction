<?php

namespace App\Http\Controllers\Backend\Subcontractors;

use App\DataTables\SubcontractorContractDataTable;
use App\Enums\RecordStatus;
use App\Enums\SubcontractorContractStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Subcontractors\SubcontractorContractRequest;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Modules\Subcontractors\Services\SubcontractorService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class SubcontractorContractController extends Controller
{
    public function __construct(private readonly SubcontractorService $subcontractorService) {}

    public function index(SubcontractorContractDataTable $dataTable)
    {
        return $dataTable->render('admin.subcontractors.contracts.index', [
            'statuses' => SubcontractorContractStatus::options(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.subcontractors.contracts.create', [
            'contract' => new SubcontractorContract([
                'status' => SubcontractorContractStatus::Draft,
                'retention_percent' => config('construction.subcontractor.retention_percent', 10),
                'withholding_percent' => config('construction.subcontractor.withholding_percent', 3),
            ]),
            'subcontractors' => $this->subcontractorOptions(),
            'sites' => $this->siteOptions($request),
            'statuses' => SubcontractorContractStatus::options(),
        ]);
    }

    public function store(SubcontractorContractRequest $request)
    {
        $contract = $this->subcontractorService->createContract($request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($contract)->event('created')->log('Created subcontractor contract');

        return to_route('admin.subcontractors.contracts.index')->withSuccess(__('Contract created successfully.'));
    }

    public function show(SubcontractorContract $contract)
    {
        $contract->load(['subcontractor', 'site', 'creator']);

        return view('admin.subcontractors.contracts.show', [
            'contract' => $contract,
        ]);
    }

    public function edit(Request $request, SubcontractorContract $contract)
    {
        return view('admin.subcontractors.contracts.edit', [
            'contract' => $contract,
            'subcontractors' => $this->subcontractorOptions(),
            'sites' => $this->siteOptions($request),
            'statuses' => SubcontractorContractStatus::options(),
        ]);
    }

    public function update(SubcontractorContractRequest $request, SubcontractorContract $contract)
    {
        $contract = $this->subcontractorService->updateContract($contract, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($contract)->event('updated')->log('Updated subcontractor contract');

        return to_route('admin.subcontractors.contracts.index')->withSuccess(__('Contract updated successfully.'));
    }

    private function subcontractorOptions(): array
    {
        return Subcontractor::query()
            ->where('status', RecordStatus::Active->value)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    private function siteOptions(Request $request): array
    {
        return SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }
}
