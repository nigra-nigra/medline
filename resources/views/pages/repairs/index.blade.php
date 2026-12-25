<?php
use App\Models\Repair;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Мои заявки')] class extends Component {
    public function with(): array { return ['repairs' => auth()->user()->repairs()->with('status')->latest()->get()]; }
}; ?>
<x-pages.app title="Мои заявки">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><flux:heading size="xl" level="1">Мои заявки</flux:heading><flux:subheading class="mt-2">История заявок на ремонт оборудования.</flux:subheading></div><flux:button :href="route('repairs.create')" variant="primary" wire:navigate>Подать заявку</flux:button></div>
    @if (session('success'))<flux:callout class="mt-6" variant="success">{{ session('success') }}</flux:callout>@endif
    <div class="mt-6 grid gap-4 lg:grid-cols-2">@forelse ($repairs as $repair)<x-repair-card :repair="$repair" />@empty<div class="rounded-2xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700"><flux:heading size="lg">Заявок пока нет</flux:heading><flux:text class="mt-2">Подайте первую заявку на ремонт оборудования.</flux:text></div>@endforelse</div>
</x-pages.app>
