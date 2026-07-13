<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AppResource;
use App\Models\SiteSetting;
use App\Services\AppService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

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

    #[OA\Get(
        path: "/apps",
        summary: "List all active and hot apps",
        description: "Returns active app listings segregated into all_apps and hot_apps.",
        tags: ["Apps"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(
                            property: "data",
                            properties: [
                                new OA\Property(
                                    property: "all_apps",
                                    type: "array",
                                    items: new OA\Items(ref: "#/components/schemas/AppResource")
                                ),
                                new OA\Property(
                                    property: "hot_apps",
                                    type: "array",
                                    items: new OA\Items(ref: "#/components/schemas/AppResource")
                                )
                            ],
                            type: "object"
                        ),
                        new OA\Property(
                            property: "meta",
                            properties: [
                                new OA\Property(property: "all_count", type: "integer", example: 10),
                                new OA\Property(property: "hot_count", type: "integer", example: 3)
                            ],
                            type: "object"
                        )
                    ]
                )
            )
        ]
    )]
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

    #[OA\Get(
        path: "/apps/{slug}",
        summary: "Get single app details",
        description: "Detailed single-app payload by its slug.",
        tags: ["Apps"],
        parameters: [
            new OA\Parameter(
                name: "slug",
                in: "path",
                description: "The slug of the app listing",
                required: true,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "data", ref: "#/components/schemas/AppResource")
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Application not found",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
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

    #[OA\Get(
        path: "/settings",
        summary: "Get global site settings",
        description: "Returns global configuration (Telegram links, notifications, etc.) as a flat key-value map.",
        tags: ["Settings"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            additionalProperties: new OA\AdditionalProperties(type: "string"),
                            example: [
                                "telegram_channel" => "https://t.me/example",
                                "support_email" => "support@example.com",
                                "notification_banner" => "Welcome to Latest Yono App!"
                            ]
                        )
                    ]
                )
            )
        ]
    )]
    public function getSettings(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => SiteSetting::map(),
        ]);
    }
}

