<?php

namespace App\Repositories\Eloquent;

use App\Models\NavigationItem;
use App\Repositories\Contracts\NavigationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class NavigationRepository implements NavigationRepositoryInterface
{
    public function __construct(protected NavigationItem $model)
    {
    }

    public function allActiveOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function findActiveByRouteKey(string $routeKey): ?NavigationItem
    {
        return $this->model
            ->newQuery()
            ->active()
            ->where('route_key', $routeKey)
            ->first();
    }
}
