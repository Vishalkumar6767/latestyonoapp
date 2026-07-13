<?php

namespace App\Services;

use App\Models\NavigationItem;
use App\Support\ApiRequestContext;

/**
 * RMG geo-compliance rules and restricted-layout payload builder.
 */
class ComplianceService
{
    public function shouldRestrict(string $routeKey, ?string $geoState, bool $geoGate): bool
    {
        if (! $geoGate || $geoState === null) {
            return false;
        }

        $blocked = array_keys(config('compliance.blocked_states', []));

        return in_array($geoState, $blocked, true)
            && in_array($routeKey, config('compliance.geo_gated_route_keys', []), true);
    }

    /**
     * @return array<string, mixed>
     */
    public function buildRestrictedResponse(
        NavigationItem $navItem,
        string $routeKey,
        ApiRequestContext $context,
    ): array {
        $stateName = config("compliance.blocked_states.{$context->geoState}", $context->geoState);

        return [
            'page_id'   => $navItem->page_id,
            'route_key' => $routeKey,
            'layout'    => 'restricted_access_warning_v1',
            'title'     => $this->localizedRestrictedTitle($context->locale),
            'seo'       => null,
            'blocks'    => [
                [
                    'type'    => 'warning_banner',
                    'id'      => 'geo_block',
                    'payload' => [
                        'severity'           => 'error',
                        'icon'               => 'location_off',
                        'headline'           => 'Real-Money Gaming Not Available',
                        'message'            => "Due to local regulations, bonus listings and RMG content are unavailable in {$stateName} ({$context->geoState}).",
                        'detected_state'     => $context->geoState,
                        'detected_state_name'=> $stateName,
                    ],
                ],
                [
                    'type'    => 'text',
                    'id'      => 'compliance_note',
                    'payload' => [
                        'format'  => 'markdown',
                        'content' => 'You may still view **About Us**, **Disclaimer**, **Privacy Policy**, and **Terms & Conditions**.',
                    ],
                ],
                [
                    'type'    => 'action_row',
                    'id'      => 'allowed_nav',
                    'payload' => [
                        'actions' => [
                            [
                                'label'     => 'About Us',
                                'action'    => 'navigate',
                                'route_key' => 'about_us',
                            ],
                            [
                                'label'  => 'Contact Support',
                                'action' => 'open_email',
                                'email'  => \App\Models\SiteSetting::get('support_email', 'support@latestyonoapp.com'),
                            ],
                        ],
                    ],
                ],
            ],
            'actions' => [],
            'access'  => [
                'auth_state'        => $context->authState,
                'geo_state'         => $context->geoState,
                'is_restricted'     => true,
                'restriction_reason'=> 'state_ban',
                'blocked_states'    => array_keys(config('compliance.blocked_states', [])),
            ],
        ];
    }

    protected function localizedRestrictedTitle(string $locale): string
    {
        return match ($locale) {
            'hi-IN' => 'पहुंच प्रतिबंधित',
            default => 'Access Restricted',
        };
    }
}
