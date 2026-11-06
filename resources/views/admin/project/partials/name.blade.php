<div>
    <p class="font-semibold text-slate-900 leading-snug">
        <a href="{{ route('admin.projects.show', $project) }}" class="text-blue-600 hover:text-blue-800 hover:underline transition-colors">
            {{ $project->project_name }}
        </a>
    </p>
    <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $project->project_code }}</p>
</div>
