<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use App\Models\Badge;
use App\Services\LocalizationService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class Profile extends Component
{
    use ProfileValidationRules;

    public string $name = '';

    public string $email = '';

    public string $preferred_locale = 'en';

    public bool $leaderboard_opt_in = false;

    public ?string $profileSavedMessage = null;

    public ?string $preferencesSavedMessage = null;

    public ?string $verificationSentMessage = null;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->preferred_locale = in_array($user->preferred_locale, ['en', 'id'], true)
            ? $user->preferred_locale
            : 'en';
        $this->leaderboard_opt_in = (bool) $user->leaderboard_opt_in;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $this->profileSavedMessage = null;
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->profileSavedMessage = __('settings.profile_updated');
    }

    /**
     * Persist learner language and leaderboard preferences.
     */
    public function updateLearningPreferences(): void
    {
        $this->preferencesSavedMessage = null;

        $validated = $this->validate([
            'preferred_locale' => ['required', 'string', 'in:en,id'],
            'leaderboard_opt_in' => ['boolean'],
        ]);

        $user = Auth::user();
        $user->forceFill([
            'preferred_locale' => $validated['preferred_locale'],
            'leaderboard_opt_in' => (bool) $validated['leaderboard_opt_in'],
        ])->save();

        session()->put('locale', $validated['preferred_locale']);
        app()->setLocale($validated['preferred_locale']);

        $this->preferencesSavedMessage = __('settings.preferences_updated');
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        $this->verificationSentMessage = __('settings.verification_sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        $user = Auth::user();

        return $user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        $user = Auth::user();

        return ! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail();
    }

    public function render(LocalizationService $loc): View
    {
        $user = Auth::user();
        $locale = app()->getLocale();

        $lessonsCompleted = $user->lessonProgress()->where('status', 'completed')->count();
        $exercisesSolved = $user->exerciseCompletions()->count();
        $casesSolved = $user->gameProgress()->where('status', 'completed')->count();

        $badges = $user->badges()
            ->orderBy('badges.id')
            ->get()
            ->map(fn (Badge $badge): array => [
                'slug' => $badge->slug,
                'name' => $loc->pick($badge->name, $locale),
                'description' => $loc->pick($badge->description, $locale),
                'icon_key' => $badge->icon_key,
            ])
            ->all();

        $xpTotal = (int) $user->xp_total;
        $milestoneStep = 250;
        $xpInTier = $xpTotal % $milestoneStep;
        $xpPct = $xpTotal === 0 ? 0 : ($xpInTier === 0 ? 100 : (int) round(($xpInTier / $milestoneStep) * 100));
        $xpRemaining = $xpTotal === 0 ? $milestoneStep : ($xpInTier === 0 ? $milestoneStep : $milestoneStep - $xpInTier);
        $circumference = 226.19;
        $ringOffset = round($circumference * (1 - ($xpPct / 100)), 2);

        return view('livewire.settings.profile', [
            'user' => $user,
            'initials' => $user->initials(),
            'memberSince' => $user->created_at?->translatedFormat('M Y') ?? '—',
            'stats' => [
                'xpTotal' => $xpTotal,
                'currentStreak' => (int) $user->current_streak,
                'longestStreak' => (int) $user->longest_streak,
                'lessonsCompleted' => $lessonsCompleted,
                'exercisesSolved' => $exercisesSolved,
                'casesSolved' => $casesSolved,
            ],
            'xpPct' => $xpPct,
            'xpRemaining' => $xpRemaining,
            'ringCircumference' => $circumference,
            'ringOffset' => $ringOffset,
            'badges' => $badges,
        ])->title(__('settings.profile_title'));
    }
}
