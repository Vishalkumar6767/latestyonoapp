php<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\NavigationSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationContentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            SiteSettingsSeeder::class,
            NavigationSeeder::class,
        ]);
    }

    public function test_sidebar_returns_all_navigation_items_with_route_keys(): void
    {
        $response = $this->getJson('/api/v1/navigation/sidebar', [
            'Accept-Language' => 'en-IN',
            'X-Geo-State'     => 'MH',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'sidebar_id',
                    'version',
                    'items' => [
                        '*' => [
                            'page_id',
                            'route_key',
                            'label',
                            'content_api',
                        ],
                    ],
                ],
                'meta' => ['locale', 'auth_state', 'is_geo_blocked'],
            ]);

        $routeKeys = collect($response->json('data.items'))->pluck('route_key')->all();

        $this->assertContains('dashboard', $routeKeys);
        $this->assertContains('privacy_policy', $routeKeys);
        $this->assertContains('terms_conditions', $routeKeys);
    }

    public function test_content_page_returns_legal_document_for_privacy_policy(): void
    {
        $response = $this->getJson('/api/v1/content/page/privacy_policy', [
            'Accept-Language' => 'en-IN',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.route_key', 'privacy_policy')
            ->assertJsonPath('data.layout', 'legal_document_v1')
            ->assertJsonPath('data.access.is_restricted', false);
    }

    public function test_geo_blocked_state_swaps_bonuses_to_restricted_layout(): void
    {
        $response = $this->getJson('/api/v1/content/page/bonuses', [
            'Accept-Language' => 'en-IN',
            'X-Geo-State'     => 'TS',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.layout', 'restricted_access_warning_v1')
            ->assertJsonPath('data.access.is_restricted', true)
            ->assertJsonPath('data.access.restriction_reason', 'state_ban')
            ->assertJsonPath('meta.render_mode', 'compliance_override');
    }

    public function test_legal_pages_remain_accessible_in_blocked_states(): void
    {
        $response = $this->getJson('/api/v1/content/page/disclaimer', [
            'Accept-Language' => 'en-IN',
            'X-Geo-State'     => 'TS',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.layout', 'legal_document_v1')
            ->assertJsonPath('data.access.is_restricted', false);
    }

    public function test_dashboard_returns_dynamic_app_blocks(): void
    {
        $response = $this->getJson('/api/v1/content/page/dashboard', [
            'Accept-Language' => 'en-IN',
            'X-Geo-State'     => 'MH',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.layout', 'dashboard_grid_v1');

        $blockTypes = collect($response->json('data.blocks'))->pluck('type')->all();

        $this->assertContains('app_carousel', $blockTypes);
        $this->assertContains('app_grid', $blockTypes);
    }

    public function test_official_channel_returns_rotating_telegram_links(): void
    {
        $response = $this->getJson('/api/v1/content/page/official_channel');

        $response->assertOk()
            ->assertJsonPath('data.layout', 'action_links_v1');

        $rotation = collect($response->json('data.blocks'))
            ->firstWhere('type', 'rotating_links');

        $this->assertNotNull($rotation);
        $this->assertNotEmpty($rotation['payload']['channels']);
        $this->assertNotNull($rotation['payload']['active_channel_id']);
    }

    public function test_unknown_route_key_returns_404(): void
    {
        $response = $this->getJson('/api/v1/content/page/nonexistent_page');

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Page not found.');
    }

    public function test_maintenance_mode_returns_503(): void
    {
        SiteSetting::put('maintenance_mode', '1');

        $response = $this->getJson('/api/v1/content/page/dashboard');

        $response->assertStatus(503)
            ->assertJsonPath('success', false)
            ->assertJsonPath('meta.maintenance_mode', true);
    }

    public function test_authenticated_user_enriches_dashboard_response(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->getJson('/api/v1/content/page/dashboard', [
            'Authorization' => 'Bearer ' . $token,
            'X-Geo-State'   => 'MH',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.access.auth_state', 'authenticated');

        $blockIds = collect($response->json('data.blocks'))->pluck('id')->all();

        $this->assertContains('welcome_back', $blockIds);
    }

    public function test_hindi_locale_returns_translated_sidebar_label(): void
    {
        $response = $this->getJson('/api/v1/navigation/sidebar', [
            'Accept-Language' => 'hi-IN',
        ]);

        $dashboard = collect($response->json('data.items'))
            ->firstWhere('route_key', 'dashboard');

        $this->assertSame('डैशबोर्ड', $dashboard['label']);
    }
}
