<x-layouts::auth :title="__('auth.reset_title')" stage="reset">
    <div class="flex flex-col gap-8">
        <x-auth.heading :title="__('auth.reset_title')" />

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <x-auth.field
                name="email"
                :label="__('auth.email_label')"
                :value="old('email', request('email'))"
                type="email"
                required
                autocomplete="username"
                :placeholder="__('auth.email_placeholder')"
            />

            <x-auth.field
                name="password"
                :label="__('auth.new_password_label')"
                type="password"
                required
                autofocus
                autocomplete="new-password"
                :placeholder="__('auth.password_placeholder')"
                :hint="__('auth.password_hint')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <x-auth.field
                name="password_confirmation"
                :label="__('auth.confirm_password_label')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('auth.password_placeholder')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <x-auth.submit test-id="reset-password-button">
                {{ __('auth.reset_submit') }}
            </x-auth.submit>
        </form>

        <p class="text-sm text-text-muted">
            {{ __('auth.return_login_prefix') }}
            <a
                href="{{ route('login') }}"
                wire:navigate
                class="font-semibold text-primary underline-offset-4 hover:underline"
            >
                {{ __('auth.return_login_link') }}
            </a>
        </p>
    </div>
</x-layouts::auth>
