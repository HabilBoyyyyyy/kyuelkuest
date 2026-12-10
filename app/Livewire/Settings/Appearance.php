<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class Appearance extends Component
{
    public string $preferred_locale = 'en';

    public ?string $localeSavedMessage = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->preferred_locale = in_array($user?->preferred_locale, ['en', 'id'], true)
            ? $user->preferred_locale
            : app()->getLocale();
    }

    public function setLocale(string $locale): void
    {
        if (! in_array($locale, ['en', 'id'], true)) {
            return;
        }

        Auth::user()->forceFill([
            'preferred_locale' => $locale,
        ])->save();

        session()->put('locale', $locale);
        app()->setLocale($locale);

        $this->preferred_locale = $locale;
        $this->localeSavedMessage = __('settings.language_saved');
    }

    public function render(): View
    {
        return view('livewire.settings.appearance')
            ->title(__('settings.appearance_title'));
    }
}
