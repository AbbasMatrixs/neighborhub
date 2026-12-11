<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

/** Comment author or admin can edit/delete a comment. */
class CommentPolicy
{
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id || $user->isAdmin();
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $this->update($user, $comment);
    }
}
