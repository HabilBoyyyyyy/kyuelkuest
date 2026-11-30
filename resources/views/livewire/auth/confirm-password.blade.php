<x-layouts::auth :title="__('auth.confirm_title')" stage="security">
    <div class="flex flex-col gap-8">
        <x-auth.heading
            :title="__('auth.confirm_title')"
            :description="__('auth.confirm_description')"
        />

        <x-auth-session-status :status="session('status')" />

        <x-passkey-verify
            options-route="passkey.confirm-options"
            submit-route="passkey.confirm"
            :label="__('auth.passkey_confirm_button')"
            :loading-label="__('auth.passkey_confirm_loading')"
            :separator="__('auth.or_password')"
        />

        <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-5">
            @csrf

            {{-- For password managers only. It has no name, so it is never submitted. --}}
            <input
                type="email"
                value="{{ auth()->user()?->email }}"
                autocomplete="username"
                class="hidden"
                tabindex="-1"
                aria-hidden="true"
                readonly
            />

            <x-auth.field
                name="password"
                :label="__('auth.password_label')"
                type="password"
                required
                autofocus
                autocomplete="current-password"
                :placeholder="__('auth.password_placeholder')"
                viewable
            />

            <x-auth.submit test-id="confirm-password-button">
                {{ __('auth.confirm_submit') }}
            </x-auth.submit>
        </form>
    </div>
</x-layouts::auth>
