<?php

namespace App\Repositories\Contracts;

use App\Models\NavigationItem;
use Illuminate\Database\Eloquent\Collection;

interface NavigationRepositoryInterface
{
    /** @return Collection<int, NavigationItem> */
    public function allActiveOrdered(): Collection;

    public function findActiveByRouteKey(string $routeKey): ?NavigationItem;
}
