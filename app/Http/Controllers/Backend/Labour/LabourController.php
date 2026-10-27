<?php

namespace App\Http\Controllers\Backend\Labour;

use App\DataTables\LabourDataTable;
use App\Enums\LabourSkillType;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Labour\LabourRequest;
use App\Models\Labourer;
use App\Modules\Labour\Services\LabourService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class LabourController extends Controller
{
    public function __construct(private readonly LabourService $labourService) {}

    public function index(LabourDataTable $dataTable)
    {
        return $dataTable->render('admin.labour.labourers.index', [
            'statuses' => RecordStatus::options(),
            'skillTypes' => LabourSkillType::options(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.labour.labourers.create', [
            'labourer' => new Labourer(['status' => RecordStatus::Active, 'skill_type' => LabourSkillType::Unskilled]),
            'statuses' => RecordStatus::options(),
            'skillTypes' => LabourSkillType::options(),
            'sites' => $this->siteOptions($request),
        ]);
    }

    public function store(LabourRequest $request)
    {
        $labourer = $this->labourService->createLabourer($request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($labourer)->event('created')->log('Created labourer');

        return to_route('admin.labour.labourers.index')->withSuccess(__('Labourer created successfully.'));
    }

    public function show(Labourer $labourer)
    {
        $labourer->load(['site', 'creator']);

        return view('admin.labour.labourers.show', [
            'labourer' => $labourer,
        ]);
    }

    public function edit(Request $request, Labourer $labourer)
    {
        return view('admin.labour.labourers.edit', [
            'labourer' => $labourer,
            'statuses' => RecordStatus::options(),
            'skillTypes' => LabourSkillType::options(),
            'sites' => $this->siteOptions($request),
        ]);
    }

    public function update(LabourRequest $request, Labourer $labourer)
    {
        $labourer = $this->labourService->updateLabourer($labourer, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($labourer)->event('updated')->log('Updated labourer');

        return to_route('admin.labour.labourers.index')->withSuccess(__('Labourer updated successfully.'));
    }

    private function siteOptions(Request $request): array
    {
        return SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }
}
