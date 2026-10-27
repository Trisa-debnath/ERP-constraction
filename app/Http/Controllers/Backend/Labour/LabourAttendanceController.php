<?php

namespace App\Http\Controllers\Backend\Labour;

use App\DataTables\LabourAttendanceDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Labour\LabourAttendanceRequest;
use App\Models\Labourer;
use App\Modules\Labour\Services\LabourAttendanceService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class LabourAttendanceController extends Controller
{
    public function __construct(private readonly LabourAttendanceService $service) {}

    public function index(LabourAttendanceDataTable $dataTable)
    {
        return $dataTable->render('admin.labour.attendances.index');
    }

    public function create(Request $request)
    {
        return view('admin.labour.attendances.create', [
            'labourers' => $this->labourerOptions(),
            'sites' => $this->siteOptions($request),
        ]);
    }

    public function store(LabourAttendanceRequest $request)
    {
        $this->service->record($request->validated(), $request->user());

        return to_route('admin.labour.attendances.index')->withSuccess(__('Attendance recorded successfully.'));
    }

    private function labourerOptions(): array
    {
        return Labourer::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Labourer $l) => [$l->id => $l->name.' ('.$l->labour_code.')'])
            ->all();
    }

    private function siteOptions(Request $request): array
    {
        return SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }
}
