<span class="text-[#4A5568]">
    {{ $user->last_login_at?->diffForHumans() ?? __('Never') }}
</span>
