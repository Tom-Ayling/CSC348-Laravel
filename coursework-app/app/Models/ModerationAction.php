<?php

namespace App\Models;

use App\Enums\ModerationActionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['action'])]
class ModerationAction extends Model
{
    protected function casts(): array
    {
        return [
            'action' => ModerationActionType::class,
        ];
    }

    /**
     * Log an action taken by a moderator
     */
    public static function record(Recipe|Comment $subject, User $moderator, ModerationActionType $action): self
    {
        $entry = new self(['action' => $action]);
        $entry->moderator()->associate($moderator);
        $subject->moderationActions()->save($entry);

        return $entry;
    }

    /**
     * The recipe or comment this action was taken on
     *
     * @return MorphTo<Model, $this>
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * The moderator who took this action, null if their account is deleted
     *
     * @return BelongsTo<User, $this>
     */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
