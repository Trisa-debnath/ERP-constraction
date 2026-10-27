<?php

namespace App\Http\Controllers\Backend\Occupancy;

use App\DataTables\OccupancyAllocationDataTable;
use App\DataTables\OccupantDataTable;
use App\Enums\ConstructionRole;
use App\Enums\OccupancyStatus;
use App\Enums\OccupantType;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Occupancy\OccupancyAllocationRequest;
use App\Http\Requests\Backend\Occupancy\OccupancyReleaseRequest;
use App\Http\Requests\Backend\Occupancy\OccupancyTransferRequest;
use App\Http\Requests\Backend\Occupancy\OccupantRequest;
use App\Models\Employee;
use App\Models\Occupant;
use App\Models\Site;
use App\Models\Supplier;
use App\Modules\Occupancy\Services\OccupancyService;
use App\Repositories\OccupantRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class OccupantController extends Controller
{
    public function __construct(private readonly OccupancyService $occupancyService) {}

    public function index(OccupantDataTable $dataTable)
    {
        return $dataTable->render('admin.occupancy.occupants.index', [
            'statuses' => RecordStatus::options(),
            'types' => OccupantType::options(),
            'sites' => $this->sitesFor(auth()->user()),
        ]);
    }

    public function allocationsIndex(OccupancyAllocationDataTable $dataTable)
    {
        return $dataTable->render('admin.occupancy.allocations.index', [
            'statuses' => OccupancyStatus::options(),
            'types' => OccupantType::options(),
            'sites' => $this->sitesFor(auth()->user()),
        ]);
    }

    public function create()
    {
        return view('admin.occupancy.occupants.create', $this->formData(new Occupant(['status' => RecordStatus::Active])));
    }

    public function store(OccupantRequest $request)
    {
        $occupant = $this->occupancyService->createOccupant($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($occupant)->event('created')->log('Created occupant');

        return to_route('admin.occupancy.occupants.index')->withSuccess(__('Occupant registered successfully.'));
    }

    public function show(Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail(auth()->user(), $occupant->id);

        return view('admin.occupancy.occupants.show', [
            'occupant' => $occupant,
        ]);
    }

    public function edit(Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail(auth()->user(), $occupant->id);

        return view('admin.occupancy.occupants.edit', $this->formData($occupant));
    }

    public function update(OccupantRequest $request, Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail($request->user(), $occupant->id);
        $occupant = $this->occupancyService->updateOccupant($occupant, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($occupant)->event('updated')->log('Updated occupant');

        return to_route('admin.occupancy.occupants.show', $occupant)->withSuccess(__('Occupant updated successfully.'));
    }

    public function createAllocation(Request $request)
    {
        $occupant = $this->selectedOccupant($request);

        return view('admin.occupancy.allocations.create', [
            'occupant' => $occupant,
            'occupants' => $this->allocatableOccupantsFor(auth()->user(), $occupant),
            'sites' => $this->sitesFor(auth()->user()),
        ]);
    }

    public function storeAllocation(OccupancyAllocationRequest $request)
    {
        $occupant = $this->resolveAllocationOccupant($request);
        $allocation = $this->occupancyService->allocate($occupant, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($allocation)->event('allocated')->log('Allocated occupant');

        return to_route('admin.occupancy.occupants.show', $occupant)->withSuccess(__('Occupant allocated successfully.'));
    }

    public function createOccupantAllocation(Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail(auth()->user(), $occupant->id);

        return redirect()->route('admin.occupancy.allocations.create', [
            'occupant_id' => $occupant->id,
        ]);
    }

    public function storeOccupantAllocation(OccupancyAllocationRequest $request, Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail($request->user(), $occupant->id);
        $allocation = $this->occupancyService->allocate($occupant, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($allocation)->event('allocated')->log('Allocated occupant');

        return to_route('admin.occupancy.occupants.show', $occupant)->withSuccess(__('Occupant allocated successfully.'));
    }

    public function createTransfer(Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail(auth()->user(), $occupant->id);

        return view('admin.occupancy.occupants.transfer', [
            'occupant' => $occupant,
            'sites' => $this->sitesFor(auth()->user()),
        ]);
    }

    public function storeTransfer(OccupancyTransferRequest $request, Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail($request->user(), $occupant->id);
        [, $newAllocation] = $this->occupancyService->transfer($occupant, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($newAllocation)->event('transferred')->log('Transferred occupant');

        return to_route('admin.occupancy.occupants.show', $occupant)->withSuccess(__('Occupant transferred successfully.'));
    }

    public function createRelease(Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail(auth()->user(), $occupant->id);

        return view('admin.occupancy.occupants.release', [
            'occupant' => $occupant,
        ]);
    }

    public function storeRelease(OccupancyReleaseRequest $request, Occupant $occupant)
    {
        $occupant = OccupantRepository::accessibleFindOrFail($request->user(), $occupant->id);
        $allocation = $this->occupancyService->release($occupant, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($allocation)->event('released')->log('Released occupant');

        return to_route('admin.occupancy.occupants.show', $occupant)->withSuccess(__('Occupant released successfully.'));
    }

    private function formData(Occupant $occupant): array
    {
        $occupant->loadMissing(['linkedEmployee.designation', 'linkedSupplier', 'activeAllocation.site.project', 'allocations.site.project']);

        return [
            'occupant' => $occupant,
            'types' => OccupantType::options(),
            'statuses' => RecordStatus::options(),
            'employees' => Employee::query()->orderBy('name')->get(),
            'suppliers' => Supplier::query()->orderBy('supplier_name')->get(),
        ];
    }

    private function sitesFor($user)
    {
        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return Site::query()->active()->orderBy('site_name')->get();
        }

        return SiteRepository::accessibleQuery($user)->orderBy('site_name')->get();
    }

    private function selectedOccupant(Request $request): ?Occupant
    {
        $occupantId = $request->integer('occupant_id');

        if ($occupantId <= 0) {
            return null;
        }

        return OccupantRepository::accessibleFindOrFail($request->user() ?? auth()->user(), $occupantId);
    }

    private function resolveAllocationOccupant(OccupancyAllocationRequest $request): Occupant
    {
        $occupantId = $request->integer('occupant_id');

        return OccupantRepository::accessibleFindOrFail($request->user(), $occupantId);
    }

    private function allocatableOccupantsFor($user, ?Occupant $selectedOccupant = null)
    {
        return OccupantRepository::accessibleQuery($user)
            ->select('occupants.*')
            ->where(function ($query) use ($selectedOccupant) {
                $query->whereDoesntHave('activeAllocation');

                if ($selectedOccupant !== null) {
                    $query->orWhere('occupants.id', $selectedOccupant->id);
                }
            })
            ->orderBy('occupant_name')
            ->get();
    }
}
