<?php

namespace App\Services;

use App\Http\Resources\V1\AppResource;
use App\Models\NavigationItem;
use App\Models\SiteSetting;
use App\Repositories\Contracts\ContentPageRepositoryInterface;
use App\Repositories\Contracts\NavigationRepositoryInterface;
use App\Repositories\Contracts\TelegramChannelRepositoryInterface;
use App\Support\ApiRequestContext;

class ContentPageService
{
    public function __construct(
        protected NavigationRepositoryInterface $navigation,
        protected ContentPageRepositoryInterface $contentPages,
        protected TelegramChannelRepositoryInterface $telegramChannels,
        protected ComplianceService $compliance,
        protected AppService $appService,
    ) {
    }

    /**
     * @return array<string, mixed>|null
     */
    public function resolve(string $routeKey, ApiRequestContext $context): ?array
    {
        if (SiteSetting::get('maintenance_mode', '0') === '1') {
            return null;
        }

        $navItem = $this->navigation->findActiveByRouteKey($routeKey);

        if (! $navItem) {
            return null;
        }

        $page = $this->contentPages->findActiveByRouteKey($routeKey);

        if (! $page) {
            return null;
        }

        if ($this->compliance->shouldRestrict($routeKey, $context->geoState, $navItem->geo_gate)) {
            return $this->compliance->buildRestrictedResponse($navItem, $routeKey, $context);
        }

        if ($navItem->requires_auth && ! $context->isAuthenticated()) {
            return $this->buildLoginPrompt($navItem, $page, $context);
        }

        return match ($routeKey) {
            'dashboard'        => $this->buildDashboard($navItem, $page, $context),
            'official_channel' => $this->buildOfficialChannel($navItem, $page, $context),
            'bonuses'          => $this->buildBonuses($navItem, $page, $context),
            default            => $this->buildStaticPage($navItem, $page, $context),
        };
    }

    public function isMaintenanceMode(): bool
    {
        return SiteSetting::get('maintenance_mode', '0') === '1';
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildStaticPage(NavigationItem $navItem, $page, ApiRequestContext $context): array
    {
        $translation = $this->contentPages->findTranslation($page, $context->locale);

        return $this->envelope(
            $navItem,
            $page->layout,
            $translation?->title ?? $navItem->localizedLabel($context->locale),
            $translation?->blocks_json ?? [],
            $translation?->seo_json,
            $context,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildDashboard(NavigationItem $navItem, $page, ApiRequestContext $context): array
    {
        $translation = $this->contentPages->findTranslation($page, $context->locale);
        $settings = SiteSetting::map();

        $blocks = [
            [
                'type'    => 'banner',
                'id'      => 'hero_banner',
                'payload' => [
                    'image_url' => null,
                    'headline'  => $settings['notification_text'] ?? 'New apps added daily!',
                    'cta'       => [
                        'label'  => 'Join Telegram',
                        'action' => 'open_url',
                        'url'    => $settings['telegram_channel_url'] ?? '#',
                    ],
                ],
            ],
            [
                'type'    => 'app_carousel',
                'id'      => 'hot_apps',
                'payload' => [
                    'title'  => $context->locale === 'hi-IN' ? 'लोकप्रिय ऐप्स' : 'Hot Apps',
                    'source' => url('/api/v1/apps'),
                    'filter' => 'hot_apps',
                    'items'  => AppResource::collection($this->appService->listHot())->resolve(),
                ],
            ],
            [
                'type'    => 'app_grid',
                'id'      => 'all_apps',
                'payload' => [
                    'title'  => $context->locale === 'hi-IN' ? 'सभी ऐप्स' : 'All Apps',
                    'source' => url('/api/v1/apps'),
                    'filter' => 'all_apps',
                    'items'  => AppResource::collection($this->appService->listActive())->resolve(),
                ],
            ],
        ];

        if ($context->isAuthenticated()) {
            $blocks[] = [
                'type'    => 'text',
                'id'      => 'welcome_back',
                'payload' => [
                    'format'  => 'markdown',
                    'content' => 'Welcome back! Your personalized recommendations will appear here soon.',
                ],
            ];
        }

        return $this->envelope(
            $navItem,
            $page->layout,
            $translation?->title ?? $navItem->localizedLabel($context->locale),
            $blocks,
            $translation?->seo_json,
            $context,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildOfficialChannel(NavigationItem $navItem, $page, ApiRequestContext $context): array
    {
        $translation = $this->contentPages->findTranslation($page, $context->locale);
        $channels = $this->telegramChannels->allActiveOrdered();
        $rotationSeed = now()->format('Y-m-d');

        $channelPayload = $channels->map(fn ($channel) => [
            'id'         => $channel->channel_key,
            'label'      => $channel->label,
            'url'        => $channel->url,
            'icon'       => $channel->icon,
            'priority'   => $channel->priority,
            'is_primary' => $channel->priority === $channels->min('priority'),
        ])->values()->all();

        $activeChannelId = $channels->isNotEmpty()
            ? $channels->values()->get(crc32($rotationSeed) % $channels->count())?->channel_key
            : null;

        $settings = SiteSetting::map();

        $blocks = [
            [
                'type'    => 'text',
                'id'      => 'intro',
                'payload' => [
                    'format'  => 'markdown',
                    'content' => $translation?->blocks_json[0]['payload']['content']
                        ?? 'Join our official channels for instant app updates, bonus alerts, and support.',
                ],
            ],
            [
                'type'    => 'rotating_links',
                'id'      => 'telegram_rotation',
                'payload' => [
                    'rotation_strategy'  => 'round_robin_daily',
                    'rotation_seed'      => $rotationSeed,
                    'channels'           => $channelPayload,
                    'active_channel_id'  => $activeChannelId,
                ],
            ],
            [
                'type'    => 'action_row',
                'id'      => 'support_actions',
                'payload' => [
                    'actions' => array_values(array_filter([
                        ! empty($settings['whatsapp_url']) ? [
                            'label'  => 'WhatsApp Support',
                            'action' => 'open_url',
                            'url'    => $settings['whatsapp_url'],
                        ] : null,
                        ! empty($settings['support_email']) ? [
                            'label'  => 'Email Support',
                            'action' => 'open_email',
                            'email'  => $settings['support_email'],
                        ] : null,
                    ])),
                ],
            ],
        ];

        return $this->envelope(
            $navItem,
            $page->layout,
            $translation?->title ?? $navItem->localizedLabel($context->locale),
            $blocks,
            $translation?->seo_json,
            $context,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildBonuses(NavigationItem $navItem, $page, ApiRequestContext $context): array
    {
        $translation = $this->contentPages->findTranslation($page, $context->locale);
        $apps = $this->appService->listActive();

        $bonusItems = $apps->map(fn ($app) => [
            'app_slug'       => $app->slug,
            'title'          => $app->title,
            'signup_bonus'   => (float) $app->signup_bonus,
            'min_withdrawal' => (float) $app->min_withdrawal,
            'logo_url'       => $app->logo_url,
            'download_url'   => $app->download_url,
            'badge'          => '₹' . number_format((float) $app->signup_bonus, 0) . ' Bonus',
        ])->values()->all();

        $blocks = [
            [
                'type'    => 'text',
                'id'      => 'bonus_intro',
                'payload' => [
                    'format'  => 'markdown',
                    'content' => $translation?->blocks_json[0]['payload']['content']
                        ?? 'Exclusive signup bonuses on top-rated RMG apps. Tap any card to download.',
                ],
            ],
            [
                'type'    => 'bonus_list',
                'id'      => 'signup_bonuses',
                'payload' => [
                    'items' => $bonusItems,
                ],
            ],
        ];

        if ($context->isAuthenticated()) {
            $blocks[] = [
                'type'    => 'text',
                'id'      => 'claim_history',
                'payload' => [
                    'format'  => 'markdown',
                    'content' => 'Your bonus claim history will appear here.',
                ],
            ];
        }

        return $this->envelope(
            $navItem,
            $page->layout,
            $translation?->title ?? $navItem->localizedLabel($context->locale),
            $blocks,
            $translation?->seo_json,
            $context,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildLoginPrompt(NavigationItem $navItem, $page, ApiRequestContext $context): array
    {
        return $this->envelope(
            $navItem,
            'login_prompt_v1',
            $navItem->localizedLabel($context->locale),
            [
                [
                    'type'    => 'text',
                    'id'      => 'login_required',
                    'payload' => [
                        'format'  => 'markdown',
                        'content' => 'Please log in to view this page.',
                    ],
                ],
                [
                    'type'    => 'action_row',
                    'id'      => 'login_cta',
                    'payload' => [
                        'actions' => [
                            [
                                'label'  => 'Log In',
                                'action' => 'navigate',
                                'url'    => url('/api/v1/auth/login'),
                            ],
                        ],
                    ],
                ],
            ],
            null,
            $context,
            isRestricted: false,
        );
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     * @param  ?array<string, mixed>  $seo
     * @return array<string, mixed>
     */
    protected function envelope(
        NavigationItem $navItem,
        string $layout,
        string $title,
        array $blocks,
        ?array $seo,
        ApiRequestContext $context,
        bool $isRestricted = false,
    ): array {
        return [
            'page_id'   => $navItem->page_id,
            'route_key' => $navItem->route_key,
            'layout'    => $layout,
            'title'     => $title,
            'seo'       => $seo,
            'blocks'    => $blocks,
            'actions'   => [],
            'access'    => [
                'auth_state'        => $context->authState,
                'geo_state'         => $context->geoState,
                'is_restricted'     => $isRestricted,
                'restriction_reason'=> $isRestricted ? 'state_ban' : null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function pageMeta(string $routeKey, ApiRequestContext $context, ?array $data): array
    {
        $meta = [
            'locale'       => $context->locale,
            'render_mode'  => ($data['layout'] ?? '') === 'restricted_access_warning_v1'
                ? 'compliance_override'
                : 'click_to_content',
            'fetched_at'   => now()->toIso8601String(),
        ];

        if (($data['layout'] ?? '') === 'restricted_access_warning_v1') {
            $meta['original_route_key'] = $routeKey;
        }

        return $meta;
    }
}
