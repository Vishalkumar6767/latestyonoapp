<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Repositories\Contracts\NavigationRepositoryInterface;
use App\Support\ApiRequestContext;
use Illuminate\Support\Facades\Cache;

class NavigationService
{
    public function __construct(protected NavigationRepositoryInterface $navigation)
    {
    }

    /**
     * @return array{sidebar_id: string, version: string, items: list<array<string, mixed>>}
     */
    public function getSidebar(ApiRequestContext $context): array
    {
        $cacheKey = sprintf(
            'navigation.sidebar:%s:%s:%s',
            $context->locale,
            $context->authState,
            $context->geoState ?? 'unknown',
        );

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($context): array {
            $items = $this->navigation->allActiveOrdered()
                ->map(fn ($item) => $this->transformItem($item, $context))
                ->values()
                ->all();

            return [
                'sidebar_id' => 'main_v1',
                'version'    => now()->format('Y.m.d'),
                'items'      => $items,
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    protected function transformItem($item, ApiRequestContext $context): array
    {
        $payload = [
            'page_id'       => $item->page_id,
            'route_key'     => $item->route_key,
            'label'         => $item->localizedLabel($context->locale),
            'icon'          => $item->icon_json,
            'sort_order'    => $item->sort_order,
            'is_visible'    => true,
            'requires_auth' => $item->requires_auth,
            'badge'         => $item->badge_json,
            'content_api'   => url("/api/v1/content/page/{$item->route_key}"),
        ];

        if ($item->geo_gate && $context->isGeoBlocked) {
            $payload['is_dimmed'] = true;
            $payload['dimmed_reason'] = 'state_ban';
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    public function sidebarMeta(ApiRequestContext $context): array
    {
        return [
            'locale'             => $context->locale,
            'auth_state'         => $context->authState,
            'geo_state'          => $context->geoState,
            'is_geo_blocked'     => $context->isGeoBlocked,
            'app_version'        => $context->appVersion,
            'cache_ttl_seconds'  => 300,
            'maintenance_mode'   => SiteSetting::get('maintenance_mode', '0') === '1',
        ];
    }
}
