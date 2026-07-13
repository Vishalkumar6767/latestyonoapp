<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('compliance.supported_locales', ['en-IN']);
        $fallback = config('compliance.default_locale', 'en-IN');
        $header = (string) $request->header('Accept-Language', $fallback);

        $locale = $this->matchLocale($header, $supported) ?? $fallback;

        $request->attributes->set('api_locale', $locale);

        return $next($request);
    }

    /**
     * @param  list<string>  $supported
     */
    protected function matchLocale(string $header, array $supported): ?string
    {
        $candidates = array_map('trim', explode(',', $header));

        foreach ($candidates as $candidate) {
            $tag = strtolower(explode(';', $candidate)[0]);

            foreach ($supported as $locale) {
                if (strtolower($locale) === $tag) {
                    return $locale;
                }
            }

            $short = explode('-', $tag)[0];

            foreach ($supported as $locale) {
                if (str_starts_with(strtolower($locale), $short)) {
                    return $locale;
                }
            }
        }

        return null;
    }
}
