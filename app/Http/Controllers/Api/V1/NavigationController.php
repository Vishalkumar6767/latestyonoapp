<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ContentPageService;
use App\Services\NavigationService;
use App\Support\ApiRequestContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NavigationController extends Controller
{
    public function __construct(protected NavigationService $navigationService)
    {
    }

    #[OA\Get(
        path: "/navigation/sidebar",
        summary: "Get sidebar navigation menu",
        description: "Returns the sidebar navigation items tailored by user authentication, locale, platform, and geo state context.",
        tags: ["Navigation"],
        parameters: [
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
                            type: "array",
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: "title", type: "string", example: "Home"),
                                    new OA\Property(property: "url", type: "string", example: "/"),
                                    new OA\Property(property: "icon", type: "string", nullable: true, example: "home"),
                                ],
                                type: "object"
                            )
                        ),
                        new OA\Property(
                            property: "meta",
                            type: "object",
                            additionalProperties: true
                        )
                    ]
                )
            )
        ]
    )]
    public function sidebar(Request $request): JsonResponse
    {
        /** @var ApiRequestContext $context */
        $context = $request->attributes->get('api_context');

        return response()->json([
            'success' => true,
            'data'    => $this->navigationService->getSidebar($context),
            'meta'    => $this->navigationService->sidebarMeta($context),
        ]);
    }
}

