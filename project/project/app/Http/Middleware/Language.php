<?php

namespace App\Http\Middleware;

use App\Models\Language as LanguageModel;
use Closure;
use Illuminate\Http\Request;

class Language
{
    public const DEFAULT_LOCALE = 'ar';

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
        $locale = session('lang');
        if ($locale === null && LanguageModel::where('short_name', self::DEFAULT_LOCALE)->exists()) {
            $locale = LanguageModel::where('status', 1)->where('default_status', 1)->value('short_name');
        }

        if (!is_string($locale)) {
            return self::DEFAULT_LOCALE;
        }

        if (in_array($locale, ['ar', 'en'], true)) {
            return $locale;
        }

        return $this->enabledLanguage($locale)?->short_name ?? self::DEFAULT_LOCALE;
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
        session()->put('lang', $locale);
        session()->put('rtl', $this->getDirection());
        app()->setLocale($locale);
    }

    public function canSelect(string $locale): bool
    {
        return in_array($locale, ['ar', 'en'], true) || $this->enabledLanguage($locale) !== null;
    }

    private function enabledLanguage(string $locale): ?LanguageModel
    {
        if (!preg_match('/^[a-z]{2,3}$/D', $locale)) {
            return null;
        }

        return LanguageModel::where('status', 1)->where('short_name', $locale)->first();
    }
}
