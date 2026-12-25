@props(['repair'])
@php
    $priorityColor = match ($repair->priority) { 'аварийный' => 'red', 'срочный' => 'amber', default => 'zinc' };
    $statusColor = match ($repair->status->title) { 'в работе' => 'blue', 'выполнена' => 'green', 'отклонена' => 'red', default => 'zinc' };
@endphp
<article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><flux:heading size="lg">{{ $repair->equipment }}</flux:heading><flux:text class="mt-1">{{ $repair->workshop }} · {{ $repair->date->format('d.m.Y') }}</flux:text></div>
        <div class="flex flex-wrap gap-2"><flux:badge :color="$priorityColor">{{ $repair->priority }}</flux:badge><flux:badge :color="$statusColor">{{ $repair->status->title }}</flux:badge></div>
    </div>
    <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
        <div><dt class="text-zinc-500">Инвентарный номер</dt><dd class="font-medium">{{ $repair->inventory }}</dd></div>
        <div><dt class="text-zinc-500">Дата ремонта</dt><dd class="font-medium">{{ $repair->date->format('d.m.Y') }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-zinc-500">Описание неисправности</dt><dd class="break-words">{{ $repair->description }}</dd></div>
        @if ($repair->comment)<div class="sm:col-span-2"><dt class="text-zinc-500">Комментарий главного механика</dt><dd class="break-words">{{ $repair->comment }}</dd></div>@endif
        {{ $slot }}
    </dl>
    {{ $actions ?? '' }}
</article>
