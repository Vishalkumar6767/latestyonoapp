<?php

namespace App\Http\Resources\V1;

use App\Models\AppListing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use OpenApi\Attributes as OA;

/**
 * Public-facing transformer for an app listing. Exposes a stable, documented
 * contract for the V1 API and hides internal columns / nullable noise.
 *
 * @mixin AppListing
 */
#[OA\Schema(
    schema: "AppResource",
    title: "App Resource",
    description: "Detailed application listing payload",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "title", type: "string", example: "Yono App"),
        new OA\Property(property: "slug", type: "string", example: "yono-app"),
        new OA\Property(property: "logo_url", type: "string", format: "uri", nullable: true, example: "https://example.com/logo.png"),
        new OA\Property(property: "signup_bonus", type: "number", format: "float", example: 100.00),
        new OA\Property(property: "min_withdrawal", type: "number", format: "float", example: 500.00),
        new OA\Property(property: "rating", type: "number", format: "float", example: 4.5),
        new OA\Property(property: "download_count", type: "integer", example: 1250),
        new OA\Property(property: "download_url", type: "string", format: "uri", nullable: true, example: "https://example.com/download"),
        new OA\Property(property: "review_text", type: "string", nullable: true, example: "Excellent app with fast withdrawals."),
        new OA\Property(property: "is_hot", type: "boolean", example: true),
        new OA\Property(property: "is_active", type: "boolean", example: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-07-07T23:00:00+05:30"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2026-07-07T23:00:00+05:30"),
    ]
)]
class AppResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'slug'           => $this->slug,
            'logo_url'       => $this->logo_url,
            'signup_bonus'   => (float) $this->signup_bonus,
            'min_withdrawal' => (float) $this->min_withdrawal,
            'rating'         => (float) $this->rating,
            'download_count' => $this->download_count,
            'download_url'   => $this->download_url,
            'review_text'    => $this->review_text,
            'is_hot'         => (bool) $this->is_hot,
            'is_active'      => (bool) $this->is_active,
            'created_at'     => optional($this->created_at)->toIso8601String(),
            'updated_at'     => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
