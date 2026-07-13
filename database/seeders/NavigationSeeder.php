<?php

namespace Database\Seeders;

use App\Models\ContentPage;
use App\Models\ContentPageTranslation;
use App\Models\NavigationItem;
use App\Models\TelegramChannel;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTelegramChannels();
        $this->seedNavigationAndPages();
    }

    protected function seedTelegramChannels(): void
    {
        $channels = [
            [
                'channel_key' => 'tg_primary',
                'label'       => 'Official Telegram Channel',
                'url'         => 'https://t.me/latestyonoapp',
                'icon'        => 'telegram',
                'priority'    => 1,
            ],
            [
                'channel_key' => 'tg_backup_1',
                'label'       => 'Backup Channel (Mirror)',
                'url'         => 'https://t.me/latestyono_backup1',
                'icon'        => 'telegram',
                'priority'    => 2,
            ],
            [
                'channel_key' => 'tg_group',
                'label'       => 'Community Group',
                'url'         => 'https://t.me/latestyonoappchat',
                'icon'        => 'telegram_group',
                'priority'    => 3,
            ],
        ];

        foreach ($channels as $channel) {
            TelegramChannel::query()->updateOrCreate(
                ['channel_key' => $channel['channel_key']],
                array_merge($channel, ['is_active' => true]),
            );
        }
    }

    protected function seedNavigationAndPages(): void
    {
        $items = [
            [
                'page_id'       => 'pg_dashboard_001',
                'route_key'     => 'dashboard',
                'label_json'    => ['en-IN' => 'Dashboard', 'hi-IN' => 'डैशबोर्ड'],
                'icon_json'     => ['type' => 'svg', 'name' => 'dashboard'],
                'badge_json'    => null,
                'sort_order'    => 1,
                'requires_auth' => false,
                'geo_gate'      => true,
                'layout'        => 'dashboard_grid_v1',
                'translations'  => [
                    'en-IN' => [
                        'title' => 'Dashboard',
                        'seo'   => ['description' => 'Browse top RMG apps with signup bonuses.'],
                        'blocks'=> [],
                    ],
                    'hi-IN' => [
                        'title' => 'डैशबोर्ड',
                        'seo'   => ['description' => 'साइनअप बोनस के साथ शीर्ष RMG ऐप्स ब्राउज़ करें।'],
                        'blocks'=> [],
                    ],
                ],
            ],
            [
                'page_id'       => 'pg_official_channel_002',
                'route_key'     => 'official_channel',
                'label_json'    => ['en-IN' => 'Official Channel', 'hi-IN' => 'आधिकारिक चैनल'],
                'icon_json'     => ['type' => 'svg', 'name' => 'telegram'],
                'badge_json'    => ['type' => 'dot', 'color' => '#22c55e'],
                'sort_order'    => 2,
                'requires_auth' => false,
                'geo_gate'      => false,
                'layout'        => 'action_links_v1',
                'translations'  => [
                    'en-IN' => [
                        'title' => 'Official Channel',
                        'seo'   => ['description' => 'Join our official Telegram channels.'],
                        'blocks'=> [
                            [
                                'type'    => 'text',
                                'id'      => 'intro',
                                'payload' => [
                                    'format'  => 'markdown',
                                    'content' => 'Join our official channels for instant app updates, bonus alerts, and support.',
                                ],
                            ],
                        ],
                    ],
                    'hi-IN' => [
                        'title' => 'आधिकारिक चैनल',
                        'seo'   => ['description' => 'हमारे आधिकारिक टेलीग्राम चैनल से जुड़ें।'],
                        'blocks'=> [
                            [
                                'type'    => 'text',
                                'id'      => 'intro',
                                'payload' => [
                                    'format'  => 'markdown',
                                    'content' => 'तुरंत ऐप अपडेट, बोनस अलर्ट और सहायता के लिए हमारे आधिकारिक चैनल से जुड़ें।',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'page_id'       => 'pg_bonuses_003',
                'route_key'     => 'bonuses',
                'label_json'    => ['en-IN' => 'Bonuses', 'hi-IN' => 'बोनस'],
                'icon_json'     => ['type' => 'svg', 'name' => 'gift'],
                'badge_json'    => ['type' => 'text', 'value' => 'HOT'],
                'sort_order'    => 3,
                'requires_auth' => false,
                'geo_gate'      => true,
                'layout'        => 'bonus_cards_v1',
                'translations'  => [
                    'en-IN' => [
                        'title' => 'Bonuses',
                        'seo'   => ['description' => 'Exclusive signup bonuses on top RMG apps.'],
                        'blocks'=> [
                            [
                                'type'    => 'text',
                                'id'      => 'bonus_intro',
                                'payload' => [
                                    'format'  => 'markdown',
                                    'content' => 'Exclusive signup bonuses on top-rated RMG apps. Tap any card to download.',
                                ],
                            ],
                        ],
                    ],
                    'hi-IN' => [
                        'title' => 'बोनस',
                        'seo'   => ['description' => 'शीर्ष RMG ऐप्स पर विशेष साइनअप बोनस।'],
                        'blocks'=> [
                            [
                                'type'    => 'text',
                                'id'      => 'bonus_intro',
                                'payload' => [
                                    'format'  => 'markdown',
                                    'content' => 'शीर्ष-RMG ऐप्स पर विशेष साइनअप बोनस। डाउनलोड करने के लिए किसी भी कार्ड पर टैप करें।',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'page_id'       => 'pg_about_us_004',
                'route_key'     => 'about_us',
                'label_json'    => ['en-IN' => 'About Us', 'hi-IN' => 'हमारे बारे में'],
                'icon_json'     => ['type' => 'svg', 'name' => 'info'],
                'badge_json'    => null,
                'sort_order'    => 4,
                'requires_auth' => false,
                'geo_gate'      => false,
                'layout'        => 'legal_document_v1',
                'translations'  => $this->legalTranslations('About Us', 'हमारे बारे में', [
                    ['Information We Collect', 'We aggregate publicly available RMG app listings to help users discover signup bonuses and download links.'],
                    ['Our Mission', 'Latest Yono App is an affiliate directory — we do not operate any gaming platform directly.'],
                    ['Contact', 'Email us at support@latestyonoapp.com for partnership or support inquiries.'],
                ]),
            ],
            [
                'page_id'       => 'pg_disclaimer_005',
                'route_key'     => 'disclaimer',
                'label_json'    => ['en-IN' => 'Disclaimer', 'hi-IN' => 'अस्वीकरण'],
                'icon_json'     => ['type' => 'svg', 'name' => 'shield'],
                'badge_json'    => null,
                'sort_order'    => 5,
                'requires_auth' => false,
                'geo_gate'      => false,
                'layout'        => 'legal_document_v1',
                'translations'  => $this->legalTranslations('Disclaimer', 'अस्वीकरण', [
                    ['No Warranty', 'All app listings and bonus amounts are provided for informational purposes only. We make no guarantees regarding availability or accuracy.'],
                    ['Third-Party Apps', 'Download links redirect to third-party platforms. Users must comply with local laws before participating in real-money gaming.'],
                    ['Age Requirement', 'You must be 18 years or older to use real-money gaming applications listed on this platform.'],
                ]),
            ],
            [
                'page_id'       => 'pg_privacy_policy_006',
                'route_key'     => 'privacy_policy',
                'label_json'    => ['en-IN' => 'Privacy Policy', 'hi-IN' => 'गोपनीयता नीति'],
                'icon_json'     => ['type' => 'svg', 'name' => 'lock'],
                'badge_json'    => null,
                'sort_order'    => 6,
                'requires_auth' => false,
                'geo_gate'      => false,
                'layout'        => 'legal_document_v1',
                'translations'  => $this->legalTranslations('Privacy Policy', 'गोपनीयता नीति', [
                    ['Information We Collect', 'We collect device information, app usage analytics, and optional account details when you register.'],
                    ['How We Use Your Data', 'Data is used to improve app recommendations, deliver notifications, and comply with applicable laws.'],
                    ['Contact', 'Email us at support@latestyonoapp.com for privacy-related requests.'],
                ]),
            ],
            [
                'page_id'       => 'pg_terms_conditions_007',
                'route_key'     => 'terms_conditions',
                'label_json'    => ['en-IN' => 'Terms & Conditions', 'hi-IN' => 'नियम और शर्तें'],
                'icon_json'     => ['type' => 'svg', 'name' => 'document'],
                'badge_json'    => null,
                'sort_order'    => 7,
                'requires_auth' => false,
                'geo_gate'      => false,
                'layout'        => 'legal_document_v1',
                'translations'  => $this->legalTranslations('Terms & Conditions', 'नियम और शर्तें', [
                    ['Acceptance', 'By accessing this application you agree to these terms and our Privacy Policy.'],
                    ['Prohibited Use', 'You may not use this service to circumvent geo-restrictions or local gaming laws.'],
                    ['Changes', 'We may update these terms at any time. Continued use constitutes acceptance of revised terms.'],
                ]),
            ],
        ];

        foreach ($items as $item) {
            $translations = $item['translations'];
            $layout = $item['layout'];
            unset($item['translations'], $item['layout']);

            $nav = NavigationItem::query()->updateOrCreate(
                ['route_key' => $item['route_key']],
                array_merge($item, ['is_active' => true]),
            );

            $page = ContentPage::query()->updateOrCreate(
                ['route_key' => $nav->route_key],
                [
                    'navigation_item_id' => $nav->id,
                    'layout'             => $layout,
                    'is_active'          => true,
                    'published_at'       => now(),
                ],
            );

            foreach ($translations as $locale => $translation) {
                ContentPageTranslation::query()->updateOrCreate(
                    [
                        'content_page_id' => $page->id,
                        'locale'          => $locale,
                    ],
                    [
                        'title'       => $translation['title'],
                        'blocks_json' => $this->buildLegalBlocks($translation['blocks'] ?? []),
                        'seo_json'    => $translation['seo'] ?? null,
                    ],
                );
            }
        }
    }

    /**
     * @param  list<array{0: string, 1: string}>  $sections
     * @return array<string, array<string, mixed>>
     */
    protected function legalTranslations(string $enTitle, string $hiTitle, array $sections): array
    {
        $enBlocks = [];
        $hiBlocks = [];

        foreach ($sections as [$heading, $body]) {
            $enBlocks[] = ['heading' => $heading, 'body' => $body];
            $hiBlocks[] = ['heading' => $heading, 'body' => $body];
        }

        return [
            'en-IN' => [
                'title'  => $enTitle,
                'seo'    => ['description' => $enTitle . ' — Latest Yono App'],
                'blocks' => $enBlocks,
            ],
            'hi-IN' => [
                'title'  => $hiTitle,
                'seo'    => ['description' => $hiTitle . ' — Latest Yono App'],
                'blocks' => $hiBlocks,
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $sections
     * @return list<array<string, mixed>>
     */
    protected function buildLegalBlocks(array $sections): array
    {
        if (empty($sections)) {
            return [];
        }

        if (isset($sections[0]['type'])) {
            return $sections;
        }

        return [
            [
                'type'    => 'legal_header',
                'id'      => 'doc_meta',
                'payload' => [
                    'last_updated' => now()->format('Y-m-d'),
                    'version'      => '1.0.0',
                ],
            ],
            [
                'type'    => 'markdown_section',
                'id'      => 'section_collection',
                'payload' => [
                    'sections' => $sections,
                ],
            ],
        ];
    }
}
