<x-layouts::auth :title="__('auth.register_title')" stage="register">
    <div class="flex flex-col gap-8">
        <x-auth.heading
            :title="__('auth.register_title')"
            :description="__('auth.register_description')"
        />

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf

            <x-auth.field
                name="name"
                :label="__('auth.name_label')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('auth.name_placeholder')"
            />

            <x-auth.field
                name="email"
                :label="__('auth.email_label')"
                type="email"
                required
                autocomplete="email"
                :placeholder="__('auth.email_placeholder')"
            />

            <x-auth.field
                name="password"
                :label="__('auth.password_label')"
                type="password"
                required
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

            <x-auth.submit test-id="register-user-button">
                {{ __('auth.register_submit') }}
            </x-auth.submit>
        </form>

        <p class="text-sm text-text-muted">
            {{ __('auth.has_account') }}
            <a
                href="{{ route('login') }}"
                wire:navigate
                class="font-semibold text-primary underline-offset-4 hover:underline"
            >
                {{ __('auth.login_link') }}
            </a>
        </p>
    </div>
</x-layouts::auth>
