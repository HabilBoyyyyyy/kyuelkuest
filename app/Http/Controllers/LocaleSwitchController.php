<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LocaleSwitchController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, SetLocaleMiddleware::SUPPORTED_LOCALES, true)) {
            abort(400, 'Unsupported locale.');
        }

        $request->session()->put('locale', $locale);

        if ($request->user() && Schema::hasColumn('users', 'preferred_locale')) {
            $request->user()->forceFill(['preferred_locale' => $locale])->save();
        }

        return redirect()->back();
    }
}
