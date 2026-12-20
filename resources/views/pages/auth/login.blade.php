<x-layouts::auth :title="__('auth.login_button')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('auth.login_title')" :description="__('auth.login_description')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="login"
                :label="__('auth.login')"
                :value="old('login')"
                type="text"
                required
                autofocus
                autocomplete="username"
                :placeholder="__('auth.login')"
            />

            <flux:input
                name="password"
                :label="__('auth.password_field')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('auth.password_field')"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('auth.login_button') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('auth.no_account') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('auth.sign_up') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
