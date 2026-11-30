<x-layouts::auth :title="__('auth.forgot_title')" stage="forgot">
    <div class="flex flex-col gap-8">
        <x-auth.heading
            :title="__('auth.forgot_title')"
            :description="__('auth.forgot_description')"
        />

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
            @csrf

            <x-auth.field
                name="email"
                :label="__('auth.email_label')"
                type="email"
                required
                autofocus
                autocomplete="email"
                :placeholder="__('auth.email_placeholder')"
            />

            <x-auth.submit test-id="email-password-reset-link-button">
                {{ __('auth.forgot_submit') }}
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
