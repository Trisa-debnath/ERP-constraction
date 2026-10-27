@extends('admin.layouts.master')

@section('title', __('Project Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Projects'), 'url' => route('admin.projects.index')]]" current="{{ __('Project Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $project->project_name }}</h1>
                    <p class="text-[#8D9BAD] mt-1">{{ $project->project_code }}</p>
                </div>
                @include('admin.project.partials.status', ['project' => $project])
            </div>

            <div class="grid grid-cols-12 gap-6 mt-6">
                <div class="col-span-12 md:col-span-4">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Project Manager') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $project->projectManager?->name ?? '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-4">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Estimated Budget') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $project->estimated_budget ? number_format((float) $project->estimated_budget, 2) : '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-4">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Archived') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $project->archived_at ? __('Yes') : __('No') }}</p>
                </div>
                <div class="col-span-12">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Description') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $project->project_description ?: '—' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Sites') }}</h3>
            <div class="space-y-3">
                @forelse ($project->sites as $site)
                    <a href="{{ route('admin.sites.show', $site) }}" class="flex items-center justify-between rounded-xl border border-[#E2E6EA] px-4 py-3 hover:bg-[#FFFBEB] transition-all">
                        <div>
                            <p class="font-semibold text-[#0F1B2D]">{{ $site->site_name }}</p>
                            <p class="text-sm text-[#8D9BAD]">{{ $site->site_code }}</p>
                        </div>
                        <span class="text-sm text-[#8D9BAD]">{{ $site->assignedSiteManager?->name ?? '—' }}</span>
                    </a>
                @empty
                    <p class="text-[#8D9BAD]">{{ __('No sites added yet.') }}</p>
                @endforelse
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $project,
            'multiple' => true,
            'sites' => $project->sites,
            'uploadRoute' => route('admin.projects.attachments.store', $project),
            'destroyRouteFactory' => fn ($attachment) => route('admin.projects.attachments.destroy', [$project, $attachment]),
            'uploadPermission' => 'admin.projects.attachments.store',
            'destroyPermission' => 'admin.projects.attachments.destroy',
        ])
    </div>
@endsection
