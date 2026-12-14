<?php

namespace App\Http\Middleware;

use App\Models\Language as LanguageModel;
use App\Models\User;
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
        $request->session()->put('rtl', $locale === 'ar' ? 1 : 0);

        return $next($request);
    }

    public function getCode(): string
    {
        $request = request();
        if (!$request->hasSession()) {
            $locale = app()->getLocale();

            return $this->canSelect($locale) ? $locale : self::DEFAULT_LOCALE;
        }

        // An older in-flight request may overwrite the session, but not a new choice cookie.
        $preference = Cookie::queued(self::PREFERENCE_COOKIE)?->getValue() ?? $request->cookie(self::PREFERENCE_COOKIE);
        if (is_string($preference)) {
            return $this->canSelect($preference) ? $preference : self::DEFAULT_LOCALE;
        }

        if (!$request->is('admin', 'admin/*') && ($user = $request->user()) instanceof User && $user->language_id) {
            return $this->accountLocale((int) $user->language_id);
        }

        $legacy = $request->session()->get('lang');

        return is_string($legacy) && $this->canSelect($legacy) ? $legacy : self::DEFAULT_LOCALE;
    }

    public function accountLocale(int $languageId): string
    {
        $locale = LanguageModel::query()->whereKey($languageId)->where('status', 1)->value('short_name');

        return is_string($locale) && $this->canSelect($locale) ? $locale : self::DEFAULT_LOCALE;
    }

    public function getDirection(): int
    {
        return $this->getCode() === 'ar' ? 1 : 0;
    }

    public function setPreference(string $locale): void
    {
        if (!$this->canSelect($locale)) {
            return;
        }

        Cookie::queue(self::PREFERENCE_COOKIE, $locale, config('session.expire_on_close') ? 0 : (int) config('session.lifetime'));
        session()->put('lang', $locale);
        session()->put('rtl', $locale === 'ar' ? 1 : 0);
        app()->setLocale($locale);
    }

    public function saveCustomerPreference(string $locale, ?User $user): void
    {
        if (!$this->canSelect($locale)) {
            return;
        }

        if ($user !== null) {
            $id = LanguageModel::query()->where('status', 1)->where('short_name', $locale)->value('id');
            if ($id !== null && (int) $user->language_id !== (int) $id) {
                $user->language_id = $id;
                $user->save();
            }
        }

        $this->setPreference($locale);
    }

    public function canSelect(string $locale): bool
    {
        return match ($locale) {
            'ar' => true,
            'en' => app(LocalizationService::class)->englishIsAvailable(),
            default => false,
        };
    }
}
