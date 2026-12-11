<?php

namespace App\Policies;

use App\Models\Alert;
use App\Models\User;

/** The owner of a alert, or any admin, may edit or delete it. */
class AlertPolicy
{
    public function update(User $user, Alert $alert): bool
    {
        return $user->id === $alert->user_id || $user->isAdmin();
    }

    public function delete(User $user, Alert $alert): bool
    {
        return $this->update($user, $alert);
    }
}
