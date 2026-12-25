<x-layouts::auth :title="__('auth.reset_password')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('auth.reset_password')" :description="__('auth.new_password_description')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <flux:input
                name="email"
                value="{{ request('email') }}"
                :label="__('auth.email')"
                type="email"
                required
                autocomplete="email"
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
                <flux:button type="submit" variant="primary" class="w-full" data-test="reset-password-button">
                    {{ __('auth.reset_password') }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>
