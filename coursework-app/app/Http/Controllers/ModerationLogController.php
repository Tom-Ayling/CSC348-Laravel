<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ModerationAction;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ModerationLogController extends Controller
{
    /**
     * list moderator actions on recipes and comments, newest first
     */
    public function __invoke(): Response
    {
        $actions = ModerationAction::query()
            ->with([
                'moderator:id,username',
                'subject' => fn (MorphTo $morph) => $morph->constrain([
                    // deleted comments are soft deleted so include them
                    Comment::class => fn (Builder $query) => $query->withTrashed()->with('recipe:id,title,url_slug'),
                ]),
            ])
            ->latest()
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ModerationAction $action) => [
                'id' => $action->id,
                'type' => $action->subject_type,
                'action' => $action->action->label(),
                'moderator' => $action->moderator?->username,
                'created_at' => $action->created_at->toIso8601String(),
                'created_at_human' => $action->created_at->diffForHumans(),
                'subject' => $this->subject($action),
            ]);

        return Inertia::render('moderation/Log', ['actions' => $actions]);
    }

    /**
     * a title and link for the recipe or comment, null if it no longer exists
     *
     * @return array{title: string, url: string}|null
     */
    private function subject(ModerationAction $action): ?array
    {
        $subject = $action->subject;

        return match (true) {
            $subject instanceof Recipe => [
                'title' => $subject->title,
                'url' => route('recipes.show', $subject),
            ],
            $subject instanceof Comment => [
                'title' => Str::limit($subject->comment_text, 60),
                'url' => route('recipes.show', $subject->recipe).'#comment-'.$subject->id,
            ],
            default => null,
        };
    }
}
