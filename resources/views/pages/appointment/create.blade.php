<?php

use App\Models\Order;
use App\Models\Status;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new class extends Component
{
    public string $specialization = '';

    public string $doctor = '';

    public string $appointment_date = '';

    public string $appointment_time = '';

    public string $reason = '';

    public string $payment = '';

    public array $specializations = [];

    public array $doctors = [];

    public array $paymentMethods = [];

    public function mount(): void
    {
        $this->specializations = [
            'терапевт',
            'стоматолог',
            'дерматолог',
            'невролог',
            'кардиолог',
            'офтальмолог',
        ];

        $this->doctors = [
            'Петрова Мария Ивановна',
            'Смирнов Алексей Викторович',
            'Кузнецова Ольга Петровна',
            'Иванов Дмитрий Сергеевич',
            'Соколова Наталья Андреевна',
            'Морозов Игорь Николаевич',
        ];

        $this->paymentMethods = [
            'наличные',
            'банковская карта',
            'безналичный расчёт / онлайн',
        ];
    }

    public function createOrder(): void
    {
        $this->validate([
            'specialization' => ['required', Rule::in($this->specializations)],
            'doctor' => ['required', Rule::in($this->doctors)],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:2000'],
            'payment' => ['required', Rule::in($this->paymentMethods)],
        ]);

        Order::create([
            'user_id' => auth()->id(),
            'status_id' => Status::where('name', Status::NEW)->value('id'),
            'specialization' => $this->specialization,
            'doctor' => $this->doctor,
            'appointment_date' => $this->appointment_date,
            'appointment_time' => $this->appointment_time,
            'reason' => $this->reason,
            'payment' => $this->payment,
        ]);

        $this->reset('specialization', 'doctor', 'appointment_date', 'appointment_time', 'reason', 'payment');

        Flux::toast(variant: 'success', text: __('Запись успешно создана.'));
    }
}; ?>

<x-pages.app title="Запись к врачу">
    <flux:heading size="xl" level="1">{{ __('Запись к врачу') }}</flux:heading>
    <flux:subheading class="mt-2">{{ __('Заполните форму, чтобы записаться на приём') }}</flux:subheading>
    <flux:separator variant="subtle" class="mt-6" />

    <form wire:submit="createOrder" class="mt-6 w-full max-w-2xl space-y-6">
        <flux:select wire:model="specialization" :label="__('Специализация')" placeholder="{{ __('Выберите специализацию') }}">
            @foreach ($specializations as $option)
                <flux:select.option :value="$option">{{ $option }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="doctor" :label="__('Врач')" placeholder="{{ __('Выберите врача') }}">
            @foreach ($doctors as $option)
                <flux:select.option :value="$option">{{ $option }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="grid gap-6 md:grid-cols-2">
            <flux:input wire:model="appointment_date" :label="__('Дата приёма')" type="date" required />
            <flux:input wire:model="appointment_time" :label="__('Время приёма')" type="time" required />
        </div>

        <flux:textarea wire:model="reason" :label="__('Причина обращения')" rows="4" required />

        <flux:radio.group wire:model="payment" :label="__('Способ оплаты')">
            @foreach ($paymentMethods as $method)
                <flux:radio name="payment" :label="$method" :value="$method" />
            @endforeach
        </flux:radio.group>

        <div class="flex items-center gap-4 pt-2">
            <flux:button variant="primary" type="submit">
                {{ __('Записаться') }}
            </flux:button>
        </div>
    </form>
</x-pages.app>