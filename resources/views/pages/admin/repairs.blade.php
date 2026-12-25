<?php
use App\Models\Repair;
use App\Models\Status;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Все заявки')] class extends Component {
    public array $statusIds = [];
    public array $comments = [];
    public function mount(): void { foreach (Repair::all() as $repair) { $this->statusIds[$repair->id] = $repair->status_id; $this->comments[$repair->id] = (string) $repair->comment; } }
    public function with(): array { return ['repairs' => Repair::with(['user', 'status'])->latest()->get(), 'statuses' => Status::orderBy('id')->get()]; }
    public function save(int $repairId): void {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $repair = Repair::findOrFail($repairId);
        $status = Status::findOrFail($this->statusIds[$repairId] ?? 0);
        $rejected = $status->title === Status::REJECTED;
        $this->validate(["comments.$repairId" => [$rejected ? 'required' : 'nullable', 'string', 'max:500']], ["comments.$repairId.required" => 'Укажите причину отклонения заявки.']);
        $repair->update(['status_id' => $status->id, 'comment' => trim($this->comments[$repairId] ?? '') ?: null]);
        Flux::toast(variant: 'success', text: 'Заявка №'.$repair->id.' сохранена');
    }
}; ?>
<x-pages.app title="Все заявки">
    <flux:heading size="xl" level="1">Все заявки на ремонт</flux:heading><flux:subheading class="mt-2">Панель главного механика.</flux:subheading>
    <div class="mt-6 grid gap-4 lg:grid-cols-2">@forelse ($repairs as $repair)<x-repair-card :repair="$repair"><div><dt class="text-zinc-500">Сотрудник</dt><dd>{{ $repair->user->fullName() }}</dd></div><div><dt class="text-zinc-500">Телефон</dt><dd>{{ $repair->user->tel }}</dd></div><div><dt class="text-zinc-500">Email</dt><dd class="break-all">{{ $repair->user->email }}</dd></div><x-slot:actions><form wire:submit="save({{ $repair->id }})" class="mt-5 grid gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-700 sm:grid-cols-[12rem_1fr_auto]"><flux:select wire:model="statusIds.{{ $repair->id }}" aria-label="Статус заявки №{{ $repair->id }}">@foreach ($statuses as $status)<flux:select.option :value="$status->id">{{ $status->title }}</flux:select.option>@endforeach</flux:select><flux:input wire:model="comments.{{ $repair->id }}" aria-label="Комментарий к заявке №{{ $repair->id }}" placeholder="Причина отклонения (если нужна)" /><flux:button type="submit" variant="primary">Сохранить</flux:button><flux:error name="comments.{{ $repair->id }}" class="sm:col-span-3" /></form></x-slot:actions></x-repair-card>@empty<div class="rounded-2xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">Заявок пока нет.</div>@endforelse</div>
</x-pages.app>
