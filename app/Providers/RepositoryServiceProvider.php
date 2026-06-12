<?php

namespace App\Providers;

use App\Repositories\Contracts\AppRepositoryInterface;
use App\Repositories\Eloquent\AppRepository;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

/**
 * Binds repository contracts to their Eloquent implementations in the
 * container. Add new contract => implementation pairs to the $bindings map
 * as the data layer grows.
 *
 * Implements DeferrableProvider so the bindings are only resolved when one of
 * the listed abstracts is actually requested.
 */
class RepositoryServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Contract => concrete implementation map.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AppRepositoryInterface::class => AppRepository::class,
    ];

    /**
     * Tell the container which abstracts this deferred provider supplies.
     *
     * @return array<int, class-string>
     */
    public function provides(): array
    {
        return [
            AppRepositoryInterface::class,
        ];
    }
}
