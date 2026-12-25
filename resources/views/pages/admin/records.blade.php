<?php

use App\Models\Order;
use App\Models\Status;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public int $editingId = 0;

    public string $status = '';

    public function changeStatus(int $orderId): void
    {
        $order = Order::findOrFail($orderId);

        $this->validate([
            'status' => ['required', 'exists:statuses,name'],
        ]);

        $order->update([
            'status_id' => Status::where('name', $this->status)->value('id'),
        ]);

        $this->editingId = 0;
        $this->status = '';

        Flux::toast(variant: 'success', text: __('Статус записи обновлён.'));
    }

    public function edit(int $orderId): void
    {
        $this->editingId = $orderId;
        $order = Order::findOrFail($orderId);
        $this->status = $order->status->name;
    }

    #[Computed]
    public function statuses(): array
    {
        return Status::query()->orderBy('id')->pluck('name')->all();
    }

    #[Computed]
    public function orders()
    {
        return Order::with(['user', 'status'])->latest()->paginate(12);
    }
}; ?>

<x-pages.app title="Все записи">
    <flux:heading size="xl" level="1">{{ __('Все записи') }}</flux:heading>
    <flux:subheading class="mt-2">{{ __('Управление записями пациентов') }}</flux:subheading>
    <flux:separator variant="subtle" class="mt-6" />

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($this->orders as $order)
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $order->user->fullName() }}</p>
                    <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-zinc-600 dark:text-zinc-400">
                        <span class="inline-flex items-center gap-1.5">
                            <flux:icon.phone class="size-3.5" /> {{ $order->user->tel }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 truncate">
                            <flux:icon.envelope class="size-3.5" /> {{ $order->user->email }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <flux:badge>{{ $order->status->name }}</flux:badge>
                <span class="text-xs text-zinc-500">{{ $order->appointment_date->format('d.m.Y') }} в {{ mb_substr($order->appointment_time, 0, 5) }}</span>
            </div>

            <flux:separator class="my-4" />

            <dl class="space-y-2 text-sm">
                <div class="flex gap-2">
                    <dt class="w-32 shrink-0 text-zinc-500">{{ __('Специализация:') }}</dt>
                    <dd class="text-zinc-700 dark:text-zinc-300">{{ $order->specialization }}</dd>
                </div>
                <div class="flex gap-2">
                    <dt class="w-32 shrink-0 text-zinc-500">{{ __('Врач:') }}</dt>
                    <dd class="text-zinc-700 dark:text-zinc-300">{{ $order->doctor }}</dd>
                </div>
                <div class="flex gap-2">
                    <dt class="w-32 shrink-0 text-zinc-500">{{ __('Оплата:') }}</dt>
                    <dd class="text-zinc-700 dark:text-zinc-300">{{ $order->payment }}</dd>
                </div>
                <div class="flex gap-2">
                    <dt class="w-32 shrink-0 text-zinc-500">{{ __('Причина:') }}</dt>
                    <dd class="text-zinc-700 dark:text-zinc-300">{{ $order->reason }}</dd>
                </div>
            </dl>

            <flux:separator class="my-4" />

            @if ($editingId === $order->id)
                <form wire:submit="changeStatus({{ $order->id }})" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <flux:select wire:model="status" :label="__('Статус')">
                            @foreach ($this->statuses as $option)
                                <flux:select.option :value="$option">{{ $option }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </div>
                    <flux:button variant="primary" type="submit" class="sm:mb-0">{{ __('Сохранить') }}</flux:button>
                </form>
            @else
                <div class="flex justify-end">
                    <flux:button variant="outline" size="sm" wire:click="edit({{ $order->id }})">
                        {{ __('Изменить статус') }}
                    </flux:button>
                </div>
            @endif
        </div>
        @empty
        <div class="md:col-span-2 rounded-xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
            <flux:icon.clipboard class="mx-auto size-10 text-zinc-300 dark:text-zinc-600" />
            <p class="mt-3 font-medium text-zinc-600 dark:text-zinc-400">{{ __('Записи пока отсутствуют') }}</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $this->orders->links() }}
    </div>
</x-pages.app>