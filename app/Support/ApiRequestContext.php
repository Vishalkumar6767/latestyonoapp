<?php

namespace App\Support;

/**
 * Immutable per-request context built by API middleware and consumed by
 * navigation/content services for locale, auth, geo, and client metadata.
 */
final class ApiRequestContext
{
    public function __construct(
        public readonly string $locale,
        public readonly string $authState,
        public readonly ?int $userId,
        public readonly ?string $geoState,
        public readonly bool $isGeoBlocked,
        public readonly string $appVersion,
        public readonly string $platform,
    ) {
    }

    public function isAuthenticated(): bool
    {
        return $this->authState === 'authenticated';
    }
}
