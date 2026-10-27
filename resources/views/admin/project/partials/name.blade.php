<div>
    <p class="text-[#0F1B2D] font-semibold">
        <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-[#FF6A00]">
            {{ $project->project_name }}
        </a>
    </p>
    <p class="text-sm text-[#8D9BAD]">{{ $project->project_code }}</p>
</div>
