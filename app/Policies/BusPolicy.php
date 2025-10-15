<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bus;

class BusPolicy
{
    public function view(User $user, Bus $bus)
    {
        return $user->id === $bus->user_id;
    }

    public function update(User $user, Bus $bus)
    {
        return $user->id === $bus->user_id;
    }

    public function delete(User $user, Bus $bus)
    {
        return $user->id === $bus->user_id;
    }
}