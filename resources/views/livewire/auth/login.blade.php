<x-layouts::auth :title="__('auth.login_title')" stage="login">
    <div class="flex flex-col gap-8">
        <x-auth.heading
            :title="__('auth.login_title')"
            :description="__('auth.login_description')"
        />

        <x-auth-session-status :status="session('status')" />

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <x-auth.field
                name="email"
                :label="__('auth.email_label')"
                type="email"
                required
                autofocus
                autocomplete="username"
                :placeholder="__('auth.email_placeholder')"
            />

            <x-auth.field
                name="password"
                :label="__('auth.password_label')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('auth.password_placeholder')"
                viewable
            >
                @if (Route::has('password.request'))
                    <x-slot:labelAction>
                        <a
                            href="{{ route('password.request') }}"
                            wire:navigate
                            class="text-xs font-medium text-text-muted transition-colors duration-100 hover:text-primary"
                        >
                            {{ __('auth.forgot_link') }}
                        </a>
                    </x-slot:labelAction>
                @endif
            </x-auth.field>

            <label for="remember" class="inline-flex min-h-8 w-fit cursor-pointer items-center gap-2.5 text-sm text-text-muted select-none">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-border bg-bg accent-[var(--color-primary)]"
                />
                <span>{{ __('auth.remember_me') }}</span>
            </label>

            <x-auth.submit test-id="login-button">
                {{ __('auth.login_submit') }}
            </x-auth.submit>
        </form>

        @if (Route::has('register'))
            <p class="text-sm text-text-muted">
                {{ __('auth.no_account') }}
                <a
                    href="{{ route('register') }}"
                    wire:navigate
                    class="font-semibold text-primary underline-offset-4 hover:underline"
                >
                    {{ __('auth.signup_link') }}
                </a>
            </p>
        @endif
    </div>
</x-layouts::auth>
