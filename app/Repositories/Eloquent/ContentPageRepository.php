<?php

namespace App\Repositories\Eloquent;

use App\Models\ContentPage;
use App\Models\ContentPageTranslation;
use App\Repositories\Contracts\ContentPageRepositoryInterface;

class ContentPageRepository implements ContentPageRepositoryInterface
{
    public function __construct(protected ContentPage $model)
    {
    }

    public function findActiveByRouteKey(string $routeKey): ?ContentPage
    {
        return $this->model
            ->newQuery()
            ->active()
            ->where('route_key', $routeKey)
            ->first();
    }

    public function findTranslation(ContentPage $page, string $locale): ?ContentPageTranslation
    {
        $translation = $page->translations()
            ->where('locale', $locale)
            ->first();

        if ($translation) {
            return $translation;
        }

        $fallback = config('compliance.default_locale', 'en-IN');

        return $page->translations()
            ->where('locale', $fallback)
            ->first();
    }
}
