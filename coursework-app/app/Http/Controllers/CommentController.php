<?php

namespace App\Http\Controllers;

use App\Enums\ModerationActionType;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\ModerationAction;
use App\Models\Recipe;
use App\Notifications\CommentReplied;
use App\Notifications\RecipeCommented;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Author columns to load
     **/
    private const array AUTHOR = ['user:id,username', 'user.profile:id,user_id,display_name'];

    /**
     * post a comment or reply on a recipe, returned as JSON
     */
    public function store(StoreCommentRequest $request, Recipe $recipe): CommentResource
    {
        abort_if($recipe->hidden_at !== null && Gate::denies('hide', $recipe), 404);

        $comment = new Comment($request->validated());
        $comment->recipe()->associate($recipe);
        $comment->user()->associate($request->user());
        $comment->save();

        $this->notifyAuthors($comment);

        return new CommentResource($comment->load(self::AUTHOR));
    }

    /**
     * edit the text of a comment, returned as JSON
     */
    public function update(Request $request, Comment $comment): CommentResource
    {
        Gate::authorize('update', $comment);

        $validated = $request->validate(
            ['comment_text' => ['required', 'string', 'min:2', 'max:2000']],
            [],
            ['comment_text' => 'comment'],
        );

        $comment->update($validated);

        return new CommentResource($comment->load(self::AUTHOR));
    }

    /**
     * soft delete a comment so its replies stay in the thread
     */
    public function destroy(Request $request, Comment $comment): CommentResource
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        // deleting own comment isn't logged
        if (! $comment->user()->is($request->user())) {
            ModerationAction::record($comment, $request->user(), ModerationActionType::CommentDeleted);
        }

        return new CommentResource($comment);
    }

    /**
     * email the parent comment's author and the recipe owner, at most once each
     */
    private function notifyAuthors(Comment $comment): void
    {
        $author = $comment->user;
        $parentAuthor = $comment->parent?->user;
        $owner = $comment->recipe->user;

        if ($parentAuthor !== null && ! $parentAuthor->is($author)) {
            $parentAuthor->notify(new CommentReplied($comment));
        }

        if (! $owner->is($author) && ! $owner->is($parentAuthor)) {
            $owner->notify(new RecipeCommented($comment));
        }
    }
}
