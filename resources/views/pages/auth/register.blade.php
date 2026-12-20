<x-layouts::auth :title="__('auth.register_title')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('auth.register_heading')" :description="__('auth.register_description')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="lastname"
                :label="__('auth.lastname')"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
                :placeholder="__('auth.lastname')"
            />

            <flux:input
                name="firstname"
                :label="__('auth.firstname')"
                :value="old('firstname')"
                type="text"
                required
                autocomplete="given-name"
                :placeholder="__('auth.firstname')"
            />

            <flux:input
                name="middlename"
                :label="__('auth.middlename')"
                :value="old('middlename')"
                type="text"
                required
                autocomplete="additional-name"
                :placeholder="__('auth.middlename')"
            />

            <flux:input
                name="tel"
                :label="__('auth.tel')"
                :value="old('tel')"
                type="tel"
                required
                autocomplete="tel"
                inputmode="tel"
                maxlength="18"
                placeholder="+7 (___) ___-__-__"
                data-phone-mask
            />

            <flux:input
                name="email"
                :label="__('auth.email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <flux:input
                name="login"
                :label="__('auth.login')"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                :placeholder="__('auth.login')"
            />

            <flux:input
                name="password"
                :label="__('auth.password_field')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('auth.password_field')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:input
                name="password_confirmation"
                :label="__('auth.password_confirmation')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('auth.password_confirmation')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('auth.sign_up') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('auth.have_account') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('auth.login_button') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
