<?php

namespace App\Http\Controllers\Backend\Labour;

use App\DataTables\LabourWeeklyPayrollDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Labour\LabourPayrollGenerateRequest;
use App\Models\LabourWeeklyPayroll;
use App\Modules\Labour\Exports\LabourWeeklyPayrollExport;
use App\Modules\Labour\Services\WeeklyPayrollService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class LabourWeeklyPayrollController extends Controller
{
    public function __construct(private readonly WeeklyPayrollService $service) {}

    public function index(LabourWeeklyPayrollDataTable $dataTable)
    {
        return $dataTable->render('admin.labour.payrolls.index');
    }

    public function create(Request $request)
    {
        return view('admin.labour.payrolls.create', [
            'sites' => $this->siteOptions($request),
        ]);
    }

    public function store(LabourPayrollGenerateRequest $request)
    {
        $payroll = $this->service->generate(
            $request->integer('site_id'),
            Carbon::parse($request->date('from_date')),
            Carbon::parse($request->date('to_date')),
            $request->user(),
        );

        activity()->causedBy($request->user())->performedOn($payroll)->event('generated')->log('Generated weekly payroll');

        return to_route('admin.labour.payrolls.show', $payroll)->withSuccess(__('Weekly payroll generated successfully.'));
    }

    public function show(LabourWeeklyPayroll $payroll)
    {
        $payroll->load(['site', 'lines.labourer', 'generator']);

        return view('admin.labour.payrolls.show', [
            'payroll' => $payroll,
        ]);
    }

    public function finalize(Request $request, LabourWeeklyPayroll $payroll)
    {
        $this->service->finalize($payroll);

        return back()->withSuccess(__('Payroll finalized.'));
    }

    public function export(Request $request, LabourWeeklyPayroll $payroll)
    {
        $payroll->load('lines.labourer');

        $format = strtolower($request->string('format')->toString()) === 'csv' ? 'csv' : 'xlsx';
        $writer = $format === 'csv' ? ExcelWriter::CSV : ExcelWriter::XLSX;

        activity()->causedBy($request->user())->performedOn($payroll)->event('exported')->log('Exported weekly payroll ('.$format.')');

        return Excel::download(new LabourWeeklyPayrollExport($payroll), $payroll->payroll_number.'.'.$format, $writer);
    }

    private function siteOptions(Request $request): array
    {
        return SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }
}
