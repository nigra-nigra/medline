<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Профиль')] class extends Component {
    use ProfileValidationRules;

    public string $lastname = '';
    public string $firstname = '';
    public string $middlename = '';
    public string $tel = '';
    public string $email = '';
    public string $login = '';

    public function mount(): void
    {
        $user = Auth::user();

        $this->lastname = $user->lastname;
        $this->firstname = $user->firstname;
        $this->middlename = $user->middlename;
        $this->tel = $user->tel;
        $this->email = $user->email;
        $this->login = $user->login;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);
        $user->save();

        Flux::toast(variant: 'success', text: __('Профиль обновлён.'));
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Профиль') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Профиль')" :subheading="__('Личные данные вашей учётной записи')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="lastname" :label="__('Фамилия')" type="text" required autofocus autocomplete="family-name" />
            <flux:input wire:model="firstname" :label="__('Имя')" type="text" required autocomplete="given-name" />
            <flux:input wire:model="middlename" :label="__('Отчество')" type="text" required autocomplete="additional-name" />
            <flux:input wire:model="tel" :label="__('Телефон')" type="tel" required autocomplete="tel" inputmode="tel" maxlength="18" placeholder="+7 (___) ___-__-__" data-phone-mask />
            <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />
            <flux:input wire:model="login" :label="__('Логин')" type="text" required autocomplete="username" />

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit" data-test="update-profile-button">
                    {{ __('Сохранить') }}
                </flux:button>
            </div>
        </form>
    </x-pages::settings.layout>
</section>
