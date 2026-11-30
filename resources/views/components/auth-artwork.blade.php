@props([
    'context' => 'login',
])

@php
    $extensions = ['webp', 'png', 'svg', 'jpg', 'jpeg'];
    $resolveAsset = static function (array $candidates) use ($extensions): ?string {
        foreach ($candidates as $base) {
            foreach ($extensions as $ext) {
                $relative = "images/auth/{$base}.{$ext}";
                if (file_exists(public_path($relative))) {
                    return asset($relative);
                }
            }
        }

        return null;
    };

    $lightArtwork = $resolveAsset(["auth-{$context}-light", 'auth-visual-light', 'auth-artwork-light']);
    $darkArtwork = $resolveAsset(["auth-{$context}-dark", 'auth-visual-dark', 'auth-artwork-dark']);
    $sharedArtwork = $resolveAsset(["auth-{$context}", 'auth-visual', 'auth-artwork']);

    $hasThemePair = $lightArtwork !== null && $darkArtwork !== null;
    $singleArtwork = $sharedArtwork ?? $lightArtwork ?? $darkArtwork;
@endphp

{{--
    Graphic Image Slot:
    Drop your artwork into `public/images/auth/` using one of these filenames (webp, png, svg, or jpg):
      - Single image for both themes: `public/images/auth/auth-visual.png`
      - Optional light & dark pair:   `public/images/auth/auth-visual-light.png` and `auth-visual-dark.png`
      - Optional per-page override:   `public/images/auth/auth-login.png`, `auth-register.png`, etc.
--}}
@if ($hasThemePair)
    <figure class="overflow-hidden rounded-lg border border-border bg-bg">
        <img
            src="{{ $lightArtwork }}"
            alt="KyuelKuest PostgreSQL learning workspace"
            width="1600"
            height="1200"
            class="auth-art is-light block aspect-[4/3] w-full object-cover"
        />
        <img
            src="{{ $darkArtwork }}"
            alt="KyuelKuest PostgreSQL learning workspace"
            width="1600"
            height="1200"
            class="auth-art is-dark block aspect-[4/3] w-full object-cover"
        />
    </figure>
@elseif ($singleArtwork !== null)
    <figure class="overflow-hidden rounded-lg border border-border bg-bg">
        <img
            src="{{ $singleArtwork }}"
            alt="KyuelKuest PostgreSQL learning workspace"
            width="1600"
            height="1200"
            class="block aspect-[4/3] w-full object-cover"
        />
    </figure>
@else
    <div
        data-auth-placeholder
        class="relative flex aspect-[4/3] w-full flex-col justify-between overflow-hidden rounded-lg border border-dashed border-border bg-bg p-5 sm:p-6"
    >
        {{-- Drafting corner registration marks --}}
        <span aria-hidden="true" class="pointer-events-none absolute left-3 top-3 h-3 w-3 border-l border-t border-text-muted/45"></span>
        <span aria-hidden="true" class="pointer-events-none absolute right-3 top-3 h-3 w-3 border-r border-t border-text-muted/45"></span>
        <span aria-hidden="true" class="pointer-events-none absolute bottom-3 left-3 h-3 w-3 border-b border-l border-text-muted/45"></span>
        <span aria-hidden="true" class="pointer-events-none absolute bottom-3 right-3 h-3 w-3 border-b border-r border-text-muted/45"></span>

        <div class="flex items-center justify-between gap-3">
            <span class="font-mono text-xs font-medium text-text-muted">
                {{ __('auth.placeholder_heading') }}
            </span>
            <span class="font-mono text-xs text-secondary">4:3</span>
        </div>

        {{-- Minimalist static relational schema wireframe while awaiting graphic image --}}
        <div class="my-auto py-4" aria-hidden="true">
            <svg viewBox="0 0 420 156" class="mx-auto h-auto w-full max-w-[540px]" fill="none">
                <rect x="8" y="16" width="152" height="106" rx="6" fill="var(--color-surface)" stroke="var(--color-border)" stroke-width="1.25" />
                <line x1="8" y1="42" x2="160" y2="42" stroke="var(--color-border)" stroke-width="1.25" />
                <text x="20" y="33" fill="var(--color-text)" font-family="JetBrains Mono, monospace" font-size="11" font-weight="600">learners</text>
                <text x="20" y="61" fill="var(--color-primary)" font-family="JetBrains Mono, monospace" font-size="10">id uuid pk</text>
                <text x="20" y="80" fill="var(--color-text-muted)" font-family="JetBrains Mono, monospace" font-size="10">email text</text>
                <text x="20" y="99" fill="var(--color-text-muted)" font-family="JetBrains Mono, monospace" font-size="10">xp_total int</text>

                <path d="M160 57 H210 V94 H256" stroke="var(--color-secondary)" stroke-width="1.5" />
                <circle cx="160" cy="57" r="3" fill="var(--color-secondary)" />
                <polygon points="256,94 249,90 249,98" fill="var(--color-secondary)" />

                <rect x="256" y="34" width="156" height="106" rx="6" fill="var(--color-surface)" stroke="var(--color-border)" stroke-width="1.25" />
                <line x1="256" y1="60" x2="412" y2="60" stroke="var(--color-border)" stroke-width="1.25" />
                <text x="268" y="51" fill="var(--color-text)" font-family="JetBrains Mono, monospace" font-size="11" font-weight="600">query_runs</text>
                <text x="268" y="79" fill="var(--color-primary)" font-family="JetBrains Mono, monospace" font-size="10">id bigint pk</text>
                <text x="268" y="98" fill="var(--color-secondary)" font-family="JetBrains Mono, monospace" font-size="10">learner_id fk</text>
                <text x="268" y="117" fill="var(--color-text-muted)" font-family="JetBrains Mono, monospace" font-size="10">passed boolean</text>
            </svg>
        </div>

        <div class="space-y-1 border-t border-border pt-3 text-left">
            <p class="font-mono text-xs font-medium text-text">{{ __('auth.placeholder_path') }}</p>
            <p class="text-xs text-text-muted">{{ __('auth.placeholder_spec') }}</p>
        </div>
    </div>
@endif
