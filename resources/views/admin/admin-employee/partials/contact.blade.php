<div class="flex flex-col gap-0.5 text-sm">
    <span class="font-medium text-gray-800">{{ $employee->email }}</span>
    @if ($employee->phone)
        <span class="text-gray-500 text-xs">{{ $employee->phone }}</span>
    @endif
</div>
