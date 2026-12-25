<?php

use App\Models\Order;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new class extends Component {
    #[Computed]
    public function orders()
    {
        return auth()->user()
            ->orders()
            ->with('status')
            ->latest()
            ->get();
    }
}; ?>

<x-pages.app title="Мои записи">
    <flux:heading size="xl" level="1">{{ __('Мои записи') }}</flux:heading>
    <flux:subheading class="mt-2">{{ __('Список ваших записей на приём') }}</flux:subheading>
    <flux:separator variant="subtle" class="mt-6" />

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($this->orders as $order)
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold">{{ $order->specialization }}</p>
                    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $order->doctor }}</p>
                </div>
                <flux:badge>{{ $order->status->name }}</flux:badge>
            </div>

            <flux:separator class="my-4" />

            <dl class="space-y-3 text-sm">
                <div class="flex items-center gap-3">
                    <flux:icon.calendar-days class="size-4 shrink-0 text-zinc-400" />
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $order->appointment_date->format('d.m.Y') }} в {{ mb_substr($order->appointment_time, 0, 5) }}</span>
                </div>
                <div class="flex items-start gap-3">
                    <flux:icon.clipboard-document class="mt-0.5 size-4 shrink-0 text-zinc-400" />
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $order->reason }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <flux:icon.banknotes class="size-4 shrink-0 text-zinc-400" />
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $order->payment }}</span>
                </div>
            </dl>
        </div>
        @empty
        <div class="md:col-span-2 rounded-xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
            <flux:icon.clipboard class="mx-auto size-10 text-zinc-300 dark:text-zinc-600" />
            <p class="mt-3 font-medium text-zinc-600 dark:text-zinc-400">{{ __('У вас пока нет записей') }}</p>
            <flux:button variant="primary" class="mt-4" :href="route('appointment.create')" wire:navigate>
                {{ __('Создать запись') }}
            </flux:button>
        </div>
        @endforelse
    </div>
</x-pages.app>