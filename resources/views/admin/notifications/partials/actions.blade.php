<div class="flex items-center gap-2 justify-center">
    @if ($notification->read_at)
        @can('admin.notifications.mark-unread')
        <form action="{{ route('admin.notifications.mark-unread', $notification) }}" method="POST" class="inline-flex">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#475467] hover:bg-[#E2E8F0]"
                title="{{ __('Mark Unread') }}">
                <i class="fa-regular fa-envelope text-xs"></i>
            </button>
        </form>
        @endcan
    @else
        @can('admin.notifications.mark-read')
        <form action="{{ route('admin.notifications.mark-read', $notification) }}" method="POST" class="inline-flex">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#BBF7D0] bg-[#ECFDF3] text-[#15803D] hover:border-[#86EFAC]"
                title="{{ __('Mark Read') }}">
                <i class="fa-regular fa-envelope-open text-xs"></i>
            </button>
        </form>
        @endcan
    @endif

    @if (filled(data_get($notification->data, 'url')))
        <a href="{{ data_get($notification->data, 'url') }}"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475467] hover:bg-[#F8FAFC]"
            title="{{ __('Open Record') }}">
            <i class="fas fa-external-link-alt text-xs"></i>
        </a>
    @endif
</div>
