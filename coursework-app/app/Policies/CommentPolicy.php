<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * a verified user can post a comment
     */
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail();
    }

    /**
     * the commenter or an admin can update a comment
     */
    public function update(User $user, Comment $comment): bool
    {
        if ($comment->trashed()) {
            return false;
        }

        return $comment->user()->is($user) || $user->isAdmin();
    }

    /**
     * a commenter, or moderators and above can delete a comment
     */
    public function delete(User $user, Comment $comment): bool
    {
        if ($comment->trashed()) {
            return false;
        }

        return $comment->user()->is($user) || $user->isModerator();
    }
}
