<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\AcceptHeader;

class ApiLanguage
{
    public function __construct(private Language $language)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $locale = null;
        foreach (AcceptHeader::fromString($request->header('Accept-Language'))->all() as $item) {
            if ($item->getQuality() <= 0) {
                continue;
            }

            $code = explode('-', strtolower($item->getValue()), 2)[0];
            if ($this->language->canSelect($code)) {
                $locale = $code;
                break;
            }
        }

        if ($locale === null && $request->bearerToken() && ($user = $request->user('sanctum')) instanceof User && $user->language_id) {
            $locale = $this->language->accountLocale((int) $user->language_id);
        }

        app()->setLocale($locale ?? Language::DEFAULT_LOCALE);

        return $next($request);
    }
}
