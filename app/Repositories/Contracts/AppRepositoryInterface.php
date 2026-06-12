<?php

namespace App\Repositories\Contracts;

use App\Models\AppListing;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Abstraction over persistence for app listings. Consumers (services,
 * controllers) depend on this contract, never on Eloquent directly, which
 * keeps business logic decoupled from the storage mechanism.
 */
interface AppRepositoryInterface
{
    /**
     * All active listings, newest first.
     *
     * @return Collection<int, AppListing>
     */
    public function allActive(): Collection;

    /**
     * Active listings flagged as "hot".
     *
     * @return Collection<int, AppListing>
     */
    public function getHotApps(): Collection;

    /**
     * Every listing (active or not) for the admin grid, paginated.
     *
     * @return LengthAwarePaginator<AppListing>
     */
    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator;

    /**
     * Resolve a single active listing by its SEO slug.
     */
    public function findBySlug(string $slug): ?AppListing;

    /**
     * Resolve any listing (regardless of status) by primary key.
     */
    public function findById(int $id): ?AppListing;

    /**
     * Persist a new listing.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): AppListing;

    /**
     * Update an existing listing and return the fresh model.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): AppListing;

    /**
     * Delete a listing by primary key.
     */
    public function delete(int $id): bool;

    /**
     * Aggregate counters for dashboard analytics cards.
     *
     * @return array{total:int, active:int, hot:int, inactive:int}
     */
    public function dashboardStats(): array;
}
