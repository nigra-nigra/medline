<x-layouts::auth :title="__('auth.forgot_password')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('auth.forgot_password')" :description="__('auth.reset_password_description')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                :label="__('auth.email')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                {{ __('auth.email_password_reset_link') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('auth.or_return_to') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('auth.login_button') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
