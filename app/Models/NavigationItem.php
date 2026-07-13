<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int         $id
 * @property string      $page_id
 * @property string      $route_key
 * @property array       $label_json
 * @property ?array      $icon_json
 * @property ?array      $badge_json
 * @property int         $sort_order
 * @property bool        $requires_auth
 * @property bool        $geo_gate
 * @property bool        $is_active
 */
class NavigationItem extends Model
{
    protected $fillable = [
        'page_id',
        'route_key',
        'label_json',
        'icon_json',
        'badge_json',
        'sort_order',
        'requires_auth',
        'geo_gate',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'label_json'    => 'array',
            'icon_json'     => 'array',
            'badge_json'    => 'array',
            'requires_auth' => 'boolean',
            'geo_gate'      => 'boolean',
            'is_active'     => 'boolean',
        ];
    }

    public function contentPage(): HasOne
    {
        return $this->hasOne(ContentPage::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'route_key';
    }

    public function localizedLabel(string $locale): string
    {
        $labels = $this->label_json ?? [];
        $fallback = config('compliance.default_locale', 'en-IN');

        return $labels[$locale]
            ?? $labels[$fallback]
            ?? $labels['en-IN']
            ?? $this->route_key;
    }
}
