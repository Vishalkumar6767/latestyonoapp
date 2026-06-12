<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AppResource;
use App\Models\SiteSetting;
use App\Services\AppService;
use Illuminate\Http\JsonResponse;

/**
 * Public, unauthenticated V1 API surface consumed by the mobile/web frontend.
 *
 * All write logic is delegated to {@see AppService}; this controller only
 * shapes HTTP responses. New behaviour for future clients should live in a
 * sibling V2 controller, leaving these responses untouched.
 */
class PublicAppController extends Controller
{
    public function __construct(protected AppService $appService)
    {
    }

    /**
     * GET /api/v1/apps
     *
     * Returns active listings segregated into `all_apps` and `hot_apps` nodes.
     */
    public function index(): JsonResponse
    {
        $all = $this->appService->listActive();
        $hot = $this->appService->listHot();

        return response()->json([
            'success' => true,
            'data'    => [
                'all_apps' => AppResource::collection($all),
                'hot_apps' => AppResource::collection($hot),
            ],
            'meta'    => [
                'all_count' => $all->count(),
                'hot_count' => $hot->count(),
            ],
        ]);
    }

    /**
     * GET /api/v1/apps/{slug}
     *
     * Detailed single-app payload, or a safe 404 envelope when missing.
     */
    public function show(string $slug): JsonResponse
    {
        $app = $this->appService->findBySlug($slug);

        if (! $app) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new AppResource($app),
        ]);
    }

    /**
     * GET /api/v1/settings
     *
     * Global site configuration (Telegram links, notifications, etc.) as a
     * flat key/value map.
     */
    public function getSettings(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => SiteSetting::map(),
        ]);
    }
}
