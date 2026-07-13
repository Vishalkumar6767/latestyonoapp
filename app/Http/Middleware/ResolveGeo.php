<?php

namespace App\Http\Middleware;

use App\Support\ApiRequestContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveGeo
{
    public function handle(Request $request, Closure $next): Response
    {
        $geoState = strtoupper(trim((string) $request->header('X-Geo-State', '')));
        $geoState = $geoState !== '' ? $geoState : null;

        $blockedStates = array_keys(config('compliance.blocked_states', []));
        $isGeoBlocked = $geoState !== null && in_array($geoState, $blockedStates, true);

        $request->attributes->set('api_geo_state', $geoState);
        $request->attributes->set('api_is_geo_blocked', $isGeoBlocked);

        $user = $request->user();
        $locale = (string) $request->attributes->get('api_locale', config('compliance.default_locale', 'en-IN'));

        $context = new ApiRequestContext(
            locale: $locale,
            authState: $user ? 'authenticated' : 'guest',
            userId: $user?->id,
            geoState: $geoState,
            isGeoBlocked: $isGeoBlocked,
            appVersion: (string) $request->header('X-App-Version', '1.0.0'),
            platform: (string) $request->header('X-Platform', 'web'),
        );

        $request->attributes->set('api_context', $context);

        return $next($request);
    }
}
