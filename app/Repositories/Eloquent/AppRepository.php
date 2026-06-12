<?php

namespace App\Repositories\Eloquent;

use App\Models\AppListing;
use App\Repositories\Contracts\AppRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Eloquent-backed implementation of {@see AppRepositoryInterface}.
 *
 * This is the ONLY place that talks to the AppListing query builder; every
 * other layer goes through the interface.
 */
class AppRepository implements AppRepositoryInterface
{
    public function __construct(protected AppListing $model)
    {
    }

    public function allActive(): Collection
    {
        return $this->model
            ->newQuery()
            ->active()
            ->orderByDesc('is_hot')
            ->orderByDesc('created_at')
            ->get();
    }

    public function getHotApps(): Collection
    {
        return $this->model
            ->newQuery()
            ->active()
            ->hot()
            ->orderByDesc('created_at')
            ->get();
    }

    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug): ?AppListing
    {
        return $this->model
            ->newQuery()
            ->active()
            ->where('slug', $slug)
            ->first();
    }

    public function findById(int $id): ?AppListing
    {
        return $this->model->newQuery()->find($id);
    }

    public function create(array $data): AppListing
    {
        return $this->model->newQuery()->create($data);
    }

    public function update(int $id, array $data): AppListing
    {
        $app = $this->findById($id);

        if (! $app) {
            throw (new ModelNotFoundException())->setModel(AppListing::class, [$id]);
        }

        $app->fill($data)->save();

        return $app->refresh();
    }

    public function delete(int $id): bool
    {
        $app = $this->findById($id);

        if (! $app) {
            throw (new ModelNotFoundException())->setModel(AppListing::class, [$id]);
        }

        return (bool) $app->delete();
    }

    public function dashboardStats(): array
    {
        $base = $this->model->newQuery();

        return [
            'total'    => (clone $base)->count(),
            'active'   => (clone $base)->where('is_active', true)->count(),
            'hot'      => (clone $base)->where('is_hot', true)->count(),
            'inactive' => (clone $base)->where('is_active', false)->count(),
        ];
    }
}
