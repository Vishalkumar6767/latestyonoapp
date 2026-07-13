<?php

namespace App\Repositories\Eloquent;

use App\Models\TelegramChannel;
use App\Repositories\Contracts\TelegramChannelRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TelegramChannelRepository implements TelegramChannelRepositoryInterface
{
    public function __construct(protected TelegramChannel $model)
    {
    }

    public function allActiveOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->active()
            ->orderBy('priority')
            ->get();
    }
}
