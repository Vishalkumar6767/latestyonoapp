<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ContentPageService;
use App\Support\ApiRequestContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ContentPageController extends Controller
{
    public function __construct(protected ContentPageService $contentPageService)
    {
    }

    #[OA\Get(
        path: "/content/page/{route_key}",
        summary: "Get content page",
        description: "Returns content and metadata for a specific content page determined by route_key.",
        tags: ["Content Pages"],
        parameters: [
            new OA\Parameter(
                name: "route_key",
                in: "path",
                description: "Unique identifier for the content page (e.g. privacy_policy, about_us)",
                required: true,
                schema: new OA\Schema(type: "string", pattern: "[a-z0-9_]+")
            ),
            new OA\Parameter(
                name: "Accept-Language",
                in: "header",
                description: "Desired language locale code",
                required: false,
                schema: new OA\Schema(type: "string", default: "en-IN")
            ),
            new OA\Parameter(
                name: "X-Geo-State",
                in: "header",
                description: "Client's current geo state code",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "X-App-Version",
                in: "header",
                description: "Client app version identifier",
                required: false,
                schema: new OA\Schema(type: "string", default: "1.0.0")
            ),
            new OA\Parameter(
                name: "X-Platform",
                in: "header",
                description: "Client platform source",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["web", "android", "ios"], default: "web")
            )
        ],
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
                            additionalProperties: true,
                            example: [
                                "title" => "Privacy Policy",
                                "content" => "This is our privacy policy content..."
                            ]
                        ),
                        new OA\Property(
                            property: "meta",
                            type: "object",
                            additionalProperties: true
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Page not found",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            ),
            new OA\Response(
                response: 503,
                description: "App under maintenance",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "App is under maintenance."),
                        new OA\Property(
                            property: "meta",
                            properties: [
                                new OA\Property(property: "maintenance_mode", type: "boolean", example: true)
                            ],
                            type: "object"
                        )
                    ]
                )
            )
        ]
    )]
    public function show(Request $request, string $routeKey): JsonResponse
    {
        /** @var ApiRequestContext $context */
        $context = $request->attributes->get('api_context');

        if ($this->contentPageService->isMaintenanceMode()) {
            return response()->json([
                'success' => false,
                'message' => 'App is under maintenance.',
                'meta'    => ['maintenance_mode' => true],
            ], 503);
        }

        $data = $this->contentPageService->resolve($routeKey, $context);

        if (! $data) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => $this->contentPageService->pageMeta($routeKey, $context, $data),
        ]);
    }
}

