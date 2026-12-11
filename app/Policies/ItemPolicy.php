<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

/** The owner of a item, or any admin, may edit or delete it. */
class ItemPolicy
{
    public function update(User $user, Item $item): bool
    {
        return $user->id === $item->user_id || $user->isAdmin();
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->update($user, $item);
    }
}
