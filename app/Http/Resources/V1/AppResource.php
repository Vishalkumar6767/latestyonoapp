<?php

namespace App\Http\Resources\V1;

use App\Models\AppListing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public-facing transformer for an app listing. Exposes a stable, documented
 * contract for the V1 API and hides internal columns / nullable noise.
 *
 * @mixin AppListing
 */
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
