<span class="inline-flex items-center rounded-full bg-[#ECFDF3] px-3 py-1 text-xs font-semibold text-[#027A48] whitespace-nowrap">
    {{ \App\Enums\NotificationType::options()[$notification->type->value] ?? $notification->type->value }}
</span>
