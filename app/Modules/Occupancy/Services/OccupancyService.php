<?php

namespace App\Modules\Occupancy\Services;

use App\Enums\OccupancyStatus;
use App\Models\OccupancyAllocation;
use App\Models\Occupant;
use App\Modules\Common\Documents\DocumentNumberService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OccupancyService
{
    public function __construct(private readonly DocumentNumberService $documentNumberService) {}

    public function createOccupant(array $data, int $actorId): Occupant
    {
        return Occupant::query()->create(array_merge($this->occupantPayload($data), [
            'occupant_code' => $this->documentNumberService->next(
                type: 'occupant',
                prefix: 'OCC',
                padding: 4,
                periodFormat: 'Y'
            ),
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]));
    }

    public function updateOccupant(Occupant $occupant, array $data, int $actorId): Occupant
    {
        $occupant->update(array_merge($this->occupantPayload($data), [
            'updated_by' => $actorId,
        ]));

        return $occupant->fresh([
            'linkedEmployee.designation',
            'linkedSupplier',
            'activeAllocation.site.project',
            'allocations.site.project',
        ]);
    }

    public function allocate(Occupant $occupant, array $data, int $actorId): OccupancyAllocation
    {
        return DB::transaction(function () use ($occupant, $data, $actorId) {
            $this->lockAllocations($occupant->id);
            $this->ensureNoActiveAllocation($occupant->id);
            $this->ensureNoDateOverlap($occupant->id, $data['allocated_from'], null);

            return $occupant->allocations()->create([
                'site_id' => $data['site_id'],
                'allocation_area' => $data['allocation_area'] ?? null,
                'allocated_from' => $data['allocated_from'],
                'expected_release_date' => $data['expected_release_date'] ?? null,
                'status' => OccupancyStatus::Active,
                'allocated_by' => $actorId,
                'remarks' => $this->composeRemarks($data['reason'] ?? null, $data['remarks'] ?? null),
            ]);
        });
    }

    public function transfer(Occupant $occupant, array $data, int $actorId): array
    {
        return DB::transaction(function () use ($occupant, $data, $actorId) {
            $this->lockAllocations($occupant->id);

            $activeAllocation = $occupant->allocations()
                ->where('status', OccupancyStatus::Active)
                ->lockForUpdate()
                ->latest('allocated_from')
                ->first();

            if ($activeAllocation === null) {
                throw ValidationException::withMessages([
                    'transfer_date' => __('The occupant does not have an active allocation to transfer.'),
                ]);
            }

            $transferDate = Carbon::parse($data['transfer_date'])->startOfDay();
            $currentEndDate = $transferDate->copy()->subDay()->toDateString();

            if ($transferDate->toDateString() <= $activeAllocation->allocated_from?->toDateString()) {
                throw ValidationException::withMessages([
                    'transfer_date' => __('Transfer date must be after the current allocation start date.'),
                ]);
            }

            if ((int) $data['site_id'] === (int) $activeAllocation->site_id
                && ($data['allocation_area'] ?? null) === $activeAllocation->allocation_area) {
                throw ValidationException::withMessages([
                    'site_id' => __('Transfer destination must be different from the current allocation.'),
                ]);
            }

            $this->ensureNoDateOverlap($occupant->id, $data['transfer_date'], $activeAllocation->id);

            $activeAllocation->update([
                'allocated_to' => $currentEndDate,
                'status' => OccupancyStatus::Ended,
                'ended_by' => $actorId,
                'end_reason' => $data['reason'],
                'remarks' => $this->appendRemark($activeAllocation->remarks, $data['remarks'] ?? null),
            ]);

            $newAllocation = $occupant->allocations()->create([
                'site_id' => $data['site_id'],
                'allocation_area' => $data['allocation_area'] ?? null,
                'allocated_from' => $data['transfer_date'],
                'expected_release_date' => $data['expected_release_date'] ?? null,
                'status' => OccupancyStatus::Active,
                'allocated_by' => $actorId,
                'remarks' => $this->composeRemarks($data['reason'], $data['remarks'] ?? null),
            ]);

            return [$activeAllocation->fresh(), $newAllocation->fresh()];
        });
    }

    public function release(Occupant $occupant, array $data, int $actorId): OccupancyAllocation
    {
        return DB::transaction(function () use ($occupant, $data, $actorId) {
            $this->lockAllocations($occupant->id);

            $activeAllocation = $occupant->allocations()
                ->where('status', OccupancyStatus::Active)
                ->lockForUpdate()
                ->latest('allocated_from')
                ->first();

            if ($activeAllocation === null) {
                throw ValidationException::withMessages([
                    'release_date' => __('The occupant does not have an active allocation to release.'),
                ]);
            }

            if ($data['release_date'] < $activeAllocation->allocated_from?->toDateString()) {
                throw ValidationException::withMessages([
                    'release_date' => __('Release date cannot be before the allocation start date.'),
                ]);
            }

            $activeAllocation->update([
                'allocated_to' => $data['release_date'],
                'status' => OccupancyStatus::Ended,
                'ended_by' => $actorId,
                'end_reason' => $data['reason'],
                'remarks' => $this->appendRemark($activeAllocation->remarks, $data['remarks'] ?? null),
            ]);

            return $activeAllocation->fresh(['site.project', 'endedBy']);
        });
    }

    private function occupantPayload(array $data): array
    {
        return [
            'occupant_name' => $data['occupant_name'],
            'identity_number' => $data['identity_number'] ?? null,
            'email' => $data['email'] ?? null,
            'contact_number' => $data['contact_number'] ?? null,
            'type' => $data['type'],
            'company_name' => $data['company_name'] ?? null,
            'address' => $data['address'] ?? null,
            'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
            'emergency_contact_number' => $data['emergency_contact_number'] ?? null,
            'linked_employee_id' => $data['linked_employee_id'] ?? null,
            'linked_supplier_id' => $data['linked_supplier_id'] ?? null,
            'status' => $data['status'],
        ];
    }

    private function ensureNoActiveAllocation(int $occupantId): void
    {
        $hasActive = OccupancyAllocation::query()
            ->where('occupant_id', $occupantId)
            ->where('status', OccupancyStatus::Active)
            ->exists();

        if ($hasActive) {
            throw ValidationException::withMessages([
                'allocated_from' => __('The occupant already has an active allocation. Use transfer or release instead.'),
            ]);
        }
    }

    private function ensureNoDateOverlap(int $occupantId, string $newStart, ?int $ignoreAllocationId = null): void
    {
        $overlapExists = OccupancyAllocation::query()
            ->where('occupant_id', $occupantId)
            ->when($ignoreAllocationId !== null, fn ($query) => $query->where('id', '!=', $ignoreAllocationId))
            ->where(function ($query) use ($newStart) {
                $query->whereNull('allocated_to')
                    ->orWhere('allocated_to', '>=', $newStart);
            })
            ->exists();

        if ($overlapExists) {
            throw ValidationException::withMessages([
                'allocated_from' => __('Allocation dates overlap with an existing occupancy history record.'),
            ]);
        }
    }

    private function lockAllocations(int $occupantId): void
    {
        OccupancyAllocation::query()
            ->where('occupant_id', $occupantId)
            ->lockForUpdate()
            ->get();
    }

    private function composeRemarks(?string $reason, ?string $remarks): ?string
    {
        return collect([
            filled($reason) ? 'Reason: '.$reason : null,
            filled($remarks) ? $remarks : null,
        ])->filter()->implode("\n");
    }

    private function appendRemark(?string $existing, ?string $newRemark): ?string
    {
        return collect([$existing, $newRemark])->filter()->implode("\n");
    }
}
