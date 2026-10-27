<div class="rounded-3xl border border-[#E2E6EA] bg-white p-6 shadow-sm">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-4 flex-wrap">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF7E8] text-[#B45309] font-bold">
                {{ strtoupper(substr($assignment->manager?->name ?? '?', 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-xl font-bold text-[#0F172A]">{{ $assignment->manager?->name ?? '—' }}</h2>
                    @if (! $assignment->assigned_to)
                        <span class="inline-flex items-center rounded-full bg-[#ECFDF3] px-3 py-1 text-xs font-semibold text-[#15803D]">
                            {{ __('Active') }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-[#FEF2F2] px-3 py-1 text-xs font-semibold text-[#DC2626]">
                            {{ __('Ended') }}
                        </span>
                    @endif
                </div>
                <p class="mt-0.5 text-sm text-[#64748B]">
                    {{ $assignment->site?->site_name ?? '—' }}
                    ·
                    {{ $assignment->site?->site_code ?? '' }}
                    ·
                    {{ $assignment->site?->project?->project_name ?? __('No project') }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            @if (! $assignment->assigned_to)
                @can('admin.sites.assignments.update')
                    <button type="button" onclick="toggleModal('end-assignment-{{ $assignment->id }}-modal')"
                        class="inline-flex items-center rounded-full border border-[#FECACA] px-4 py-2 text-sm font-medium text-[#DC2626] transition hover:bg-[#FEF2F2]">
                        {{ __('End Assignment') }}
                    </button>
                @endcan
            @endif
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-span-12 md:col-span-6 lg:col-span-3">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Assigned From') }}</p>
            <p class="mt-1 text-sm font-medium text-[#0F172A]">{{ $assignment->assigned_from?->format('d M Y') ?? '—' }}</p>
        </div>
        <div class="col-span-12 md:col-span-6 lg:col-span-3">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Assigned To') }}</p>
            <p class="mt-1 text-sm font-medium text-[#0F172A]">{{ $assignment->assigned_to?->format('d M Y') ?? __('Present') }}</p>
        </div>
        <div class="col-span-12 md:col-span-6 lg:col-span-3">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Site Manager') }}</p>
            <p class="mt-1 text-sm font-medium text-[#0F172A]">{{ $assignment->site?->assignedSiteManager?->name ?? '—' }}</p>
        </div>
        @if ($assignment->remarks)
            <div class="col-span-12 lg:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Remarks') }}</p>
                <p class="mt-1 text-sm text-[#64748B]">{{ $assignment->remarks }}</p>
            </div>
        @endif
    </div>
</div>

@if (! $assignment->assigned_to)
    @can('admin.sites.assignments.update')
        <div id="end-assignment-{{ $assignment->id }}-modal" class="modal_container" style="display: none;">
            <div class="modal_backdrop" onclick="toggleModal('end-assignment-{{ $assignment->id }}-modal')"></div>
            <div class="modal_content" style="width: 480px; max-width: 100%;">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-[#0F172A]">{{ __('End Assignment') }}</h3>
                    <button type="button" onclick="toggleModal('end-assignment-{{ $assignment->id }}-modal')" class="text-[#94A3B8] hover:text-[#0F172A]">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.sites.assignments.update', $assignment) }}">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#0F172A]">{{ __('Manager') }}</label>
                            <p class="text-base font-semibold text-[#0F172A]">{{ $assignment->manager?->name }}</p>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#0F172A]">{{ __('Site') }}</label>
                            <p class="text-base text-[#64748B]">{{ $assignment->site?->site_name }}</p>
                        </div>
                        <x-form.date-picker name="assigned_to" label="{{ __('Assigned To Date') }}"
                            :value="now()->format('Y-m-d')" col="col-span-12" />
                        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" rows="3" col="col-span-12" />
                    </div>
                    <div class="mt-6 flex items-center justify-end gap-3">
                        <button type="button" onclick="toggleModal('end-assignment-{{ $assignment->id }}-modal')"
                            class="rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B]">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit"
                            class="rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                            {{ __('End Assignment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endif
