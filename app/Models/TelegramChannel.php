<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int    $id
 * @property string $channel_key
 * @property string $label
 * @property string $url
 * @property string $icon
 * @property int    $priority
 * @property bool   $is_active
 */
class TelegramChannel extends Model
{
    protected $fillable = [
        'channel_key',
        'label',
        'url',
        'icon',
        'priority',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
