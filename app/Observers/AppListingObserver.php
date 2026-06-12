<?php

namespace App\Observers;

use App\Models\AppListing;
use Illuminate\Support\Str;

/**
 * Keeps the SEO slug in sync with the title.
 *
 * On creation the slug is always generated from the title. On update the slug
 * is only regenerated when the title actually changes, and uniqueness is
 * guaranteed by appending an incrementing suffix when collisions occur.
 */
class AppListingObserver
{
    public function creating(AppListing $app): void
    {
        if (empty($app->slug)) {
            $app->slug = $this->uniqueSlug($app->title);
        }
    }

    public function updating(AppListing $app): void
    {
        // Regenerate only if the title changed and no explicit slug was set.
        if ($app->isDirty('title') && ! $app->isDirty('slug')) {
            $app->slug = $this->uniqueSlug($app->title, $app->id);
        }
    }

    /**
     * Build a slug from the source string, ensuring uniqueness within the table.
     */
    protected function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'app';
        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug, ?int $ignoreId): bool
    {
        return AppListing::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }
}
