<?php

namespace App\Models;

use App\Observers\AppListingObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int    $id
 * @property string $title
 * @property string $slug
 * @property ?string $logo_path
 * @property float  $signup_bonus
 * @property float  $min_withdrawal
 * @property float  $rating
 * @property string $download_count
 * @property string $download_url
 * @property ?string $review_text
 * @property bool   $is_hot
 * @property bool   $is_active
 * @property-read ?string $logo_url
 */
#[ObservedBy([AppListingObserver::class])]
class AppListing extends Model
{
    use HasFactory;

    /**
     * The "apps" table backs this model; the class is named AppListing
     * to avoid colliding with Laravel's reserved App namespace concepts.
     */
    protected $table = 'apps';

    /**
     * Mass-assignable attributes. `slug` is intentionally excluded — it is
     * derived automatically by the AppListingObserver.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'logo_path',
        'signup_bonus',
        'min_withdrawal',
        'rating',
        'download_count',
        'download_url',
        'review_text',
        'is_hot',
        'is_active',
    ];

    /**
     * Virtual attributes serialized alongside the model.
     *
     * @var list<string>
     */
    protected $appends = ['logo_url'];

    /**
     * Native attribute casting.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'signup_bonus'   => 'decimal:2',
            'min_withdrawal' => 'decimal:2',
            'rating'         => 'decimal:2',
            'is_hot'         => 'boolean',
            'is_active'      => 'boolean',
        ];
    }

    /**
     * Absolute, browser-ready URL for the stored logo. Returns null when no
     * logo has been uploaded so the frontend can fall back to a placeholder.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo_path)) {
            return null;
        }

        return asset('storage/' . ltrim($this->logo_path, '/'));
    }

    /**
     * Convenience helper used by the service layer to resolve the physical
     * disk path for purge operations.
     */
    public function logoStoragePath(): ?string
    {
        return $this->logo_path ?: null;
    }

    /* ----------------------------------------------------------------
     | Query Scopes
     | ---------------------------------------------------------------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeHot(Builder $query): Builder
    {
        return $query->where('is_hot', true);
    }

    /**
     * Use the SEO slug for implicit route-model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
