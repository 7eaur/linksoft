<?php

namespace App\Http\Middleware;

use App\Models\Language as LanguageModel;
use App\Services\LocalizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class Language
{
    public const DEFAULT_LOCALE = 'ar';

    public const PREFERENCE_COOKIE = 'site_locale';

    public function handle(Request $request, Closure $next)
    {
        $locale = $this->getCode();
        app()->setLocale($locale);
        $request->session()->put('lang', $locale);
        $request->session()->put('rtl', $this->getDirection());

        return $next($request);
    }

    public function getCode(): string
    {
        // A request already in flight can save an older session after a language switch.
        $preference = Cookie::queued(self::PREFERENCE_COOKIE)?->getValue() ?? request()->cookie(self::PREFERENCE_COOKIE);
        $locale = is_string($preference) && $this->canSelect($preference) ? $preference : session('lang');
        if ($locale === null && LanguageModel::where('short_name', self::DEFAULT_LOCALE)->exists()) {
            $locale = LanguageModel::where('status', 1)->where('default_status', 1)->value('short_name');
        }

        if (!is_string($locale)) {
            return self::DEFAULT_LOCALE;
        }

        return $this->canSelect($locale) ? $locale : self::DEFAULT_LOCALE;
    }

    public function getDirection(): int
    {
        return match ($locale = $this->getCode()) {
            'ar' => 1,
            'en' => 0,
            default => (int) $this->enabledLanguage($locale)?->rtl,
        };
    }

    public function setPreference(string $locale): void
    {
        Cookie::queue(self::PREFERENCE_COOKIE, $locale, config('session.expire_on_close') ? 0 : (int) config('session.lifetime'));
        session()->put('lang', $locale);
        session()->put('rtl', $this->getDirection());
        app()->setLocale($locale);
    }

    public function canSelect(string $locale): bool
    {
        return match ($locale) {
            'ar' => true,
            'en' => app(LocalizationService::class)->englishIsAvailable(),
            default => $this->enabledLanguage($locale) !== null,
        };
    }

    private function enabledLanguage(string $locale): ?LanguageModel
    {
        if (!preg_match('/^[a-z]{2,3}$/D', $locale)) {
            return null;
        }

        return LanguageModel::where('status', 1)->where('short_name', $locale)->first();
    }
}
