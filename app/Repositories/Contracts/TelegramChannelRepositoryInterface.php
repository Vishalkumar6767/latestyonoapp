<?php

namespace App\Repositories\Contracts;

use App\Models\TelegramChannel;
use Illuminate\Database\Eloquent\Collection;

interface TelegramChannelRepositoryInterface
{
    /** @return Collection<int, TelegramChannel> */
    public function allActiveOrdered(): Collection;
}
