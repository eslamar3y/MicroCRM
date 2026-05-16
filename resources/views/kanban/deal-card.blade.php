@php
    $recordId    = $record->getKey();
    $recordTitle = $record->getAttribute($titleAttribute) ?? "#{$recordId}";
    $statusValue = $record->getAttribute($this::$recordStatusAttribute);
    $statusStr   = $statusValue instanceof \BackedEnum ? $statusValue->value : (string) $statusValue;
    $customer    = $record->relationLoaded('customer') ? $record->customer : null;
@endphp

<div
    class="filament-kanban-card group relative flex flex-col gap-1 rounded-lg border border-gray-200 bg-white px-4 py-3
           shadow-xs cursor-grab active:cursor-grabbing select-none
           hover:border-primary-400 hover:shadow-sm
           dark:border-gray-700 dark:bg-gray-900 dark:hover:border-primary-500
           transition-all duration-150"
    draggable="true"
    data-record-id="{{ $recordId }}"
    data-status="{{ $statusStr }}"
    x-on:dragstart="onDragStart($event, {{ $recordId }}, '{{ $statusStr }}')"
    x-on:dragend="onDragEnd($event)"
    @unless ($disableModal)
        x-on:click="$wire.openEditModal({{ $recordId }})"
    @endunless
    wire:key="kanban-card-{{ $recordId }}"
>
    <div class="flex items-start justify-between">
        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 leading-snug line-clamp-2 flex-1">
            {{ $recordTitle }}
        </p>
        <x-filament::icon icon="heroicon-o-bars-2" class="w-4 h-4 text-gray-300 dark:text-gray-600 ml-2 mt-0.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity" />
    </div>

    @if ($customer)
        <p class="text-xs text-gray-500 dark:text-gray-400">
            {{ $customer->name }}
        </p>
    @endif

    @php
        $amount = $record->getAttribute('amount');
    @endphp
    @if ($amount)
        <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">
            {{ number_format((float) $amount, 2) }} $
        </p>
    @endif

    <div class="flex items-center gap-2 mt-0.5">
        <span class="text-xs text-gray-400 dark:text-gray-500">#{{ $recordId }}</span>
    </div>
</div>
