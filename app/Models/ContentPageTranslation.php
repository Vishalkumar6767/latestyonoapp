<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int         $id
 * @property int         $content_page_id
 * @property string      $locale
 * @property string      $title
 * @property array       $blocks_json
 * @property ?array      $seo_json
 */
class ContentPageTranslation extends Model
{
    protected $fillable = [
        'content_page_id',
        'locale',
        'title',
        'blocks_json',
        'seo_json',
    ];

    protected function casts(): array
    {
        return [
            'blocks_json' => 'array',
            'seo_json'    => 'array',
        ];
    }

    public function contentPage(): BelongsTo
    {
        return $this->belongsTo(ContentPage::class);
    }
}
