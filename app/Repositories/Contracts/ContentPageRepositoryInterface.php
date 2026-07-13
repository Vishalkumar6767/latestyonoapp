<?php

namespace App\Repositories\Contracts;

use App\Models\ContentPage;
use App\Models\ContentPageTranslation;

interface ContentPageRepositoryInterface
{
    public function findActiveByRouteKey(string $routeKey): ?ContentPage;

    public function findTranslation(ContentPage $page, string $locale): ?ContentPageTranslation;
}
