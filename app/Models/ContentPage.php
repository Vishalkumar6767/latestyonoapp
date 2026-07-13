<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int         $id
 * @property int         $navigation_item_id
 * @property string      $route_key
 * @property string      $layout
 * @property bool        $is_active
 * @property ?\Illuminate\Support\Carbon $published_at
 */
class ContentPage extends Model
{
    protected $fillable = [
        'navigation_item_id',
        'route_key',
        'layout',
        'is_active',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active'    => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function navigationItem(): BelongsTo
    {
        return $this->belongsTo(NavigationItem::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ContentPageTranslation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'route_key';
    }
}
