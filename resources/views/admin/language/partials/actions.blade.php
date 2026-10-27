<div class="flex items-center justify-center gap-4">
    @can('admin.language.update')
        <a href="{{ route('admin.language.edit', $language->id) }}" title="{{ __('Edit') }}">
            <img src="{{ asset('admin/assets/img/icons/edit.svg') }}" alt="{{ __('Edit') }}">
        </a>
    @endcan

    @can('admin.language.delete')
        <x-action.delete :route="route('admin.language.delete', $language->id)" />
    @endcan

</div>
