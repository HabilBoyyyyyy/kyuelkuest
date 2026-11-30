<x-layouts::auth :title="__('auth.verify_title')" stage="security">
    <div class="flex flex-col gap-8">
        <x-auth.heading
            :title="__('auth.verify_title')"
            :description="__('auth.verify_description')"
        />

        @if (auth()->user())
            <p class="rounded-md border border-border bg-surface px-4 py-3 font-mono text-sm break-all text-text">
                {{ auth()->user()->email }}
            </p>
        @endif

        @if (session('status') == 'verification-link-sent')
            <x-auth-session-status :status="__('auth.verify_resent')" />
        @endif

        <div class="flex flex-col gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-auth.submit>
                    {{ __('auth.verify_resend') }}
                </x-auth.submit>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    data-test="logout-button"
                    class="inline-flex h-12 w-full cursor-pointer items-center justify-center rounded-md border border-border bg-bg px-4 text-[15px] font-semibold text-text transition-colors duration-100 hover:bg-surface-elevated active:translate-y-px"
                >
                    {{ __('auth.logout_button') }}
                </button>
            </form>
        </div>
    </div>
</x-layouts::auth>
