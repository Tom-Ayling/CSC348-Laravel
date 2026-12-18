<?php

namespace App\Enums;

enum ModerationActionType: string
{
    case Hidden = 'hidden';
    case Unhidden = 'unhidden';
    case Featured = 'featured';
    case Unfeatured = 'unfeatured';
    case CommentDeleted = 'comment_deleted';

    /**
     * The text shown for the given action on the moderation log
     */
    public function label(): string
    {
        return match ($this) {
            self::Hidden => 'Hid recipe',
            self::Unhidden => 'Unhid recipe',
            self::Featured => 'Featured recipe',
            self::Unfeatured => 'Unfeatured recipe',
            self::CommentDeleted => 'Deleted comment',
        };
    }
}
