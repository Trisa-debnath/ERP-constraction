<?php

namespace App\Http\Controllers\Backend\Subcontractors;

use App\DataTables\SubcontractorDataTable;
use App\Enums\RecordStatus;
use App\Enums\SubcontractorType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Subcontractors\SubcontractorRequest;
use App\Models\Subcontractor;
use App\Modules\Subcontractors\Services\SubcontractorService;

class SubcontractorController extends Controller
{
    public function __construct(private readonly SubcontractorService $subcontractorService) {}

    public function index(SubcontractorDataTable $dataTable)
    {
        return $dataTable->render('admin.subcontractors.subcontractors.index', [
            'statuses' => RecordStatus::options(),
            'types' => SubcontractorType::options(),
        ]);
    }

    public function create()
    {
        return view('admin.subcontractors.subcontractors.create', [
            'subcontractor' => new Subcontractor(['status' => RecordStatus::Active, 'type' => SubcontractorType::Individual]),
            'statuses' => RecordStatus::options(),
            'types' => SubcontractorType::options(),
        ]);
    }

    public function store(SubcontractorRequest $request)
    {
        $subcontractor = $this->subcontractorService->createSubcontractor($request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($subcontractor)->event('created')->log('Created subcontractor');

        return to_route('admin.subcontractors.subcontractors.index')->withSuccess(__('Subcontractor created successfully.'));
    }

    public function show(Subcontractor $subcontractor)
    {
        $subcontractor->load(['contracts.site', 'creator']);

        return view('admin.subcontractors.subcontractors.show', [
            'subcontractor' => $subcontractor,
        ]);
    }

    public function edit(Subcontractor $subcontractor)
    {
        return view('admin.subcontractors.subcontractors.edit', [
            'subcontractor' => $subcontractor,
            'statuses' => RecordStatus::options(),
            'types' => SubcontractorType::options(),
        ]);
    }

    public function update(SubcontractorRequest $request, Subcontractor $subcontractor)
    {
        $subcontractor = $this->subcontractorService->updateSubcontractor($subcontractor, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($subcontractor)->event('updated')->log('Updated subcontractor');

        return to_route('admin.subcontractors.subcontractors.index')->withSuccess(__('Subcontractor updated successfully.'));
    }
}
