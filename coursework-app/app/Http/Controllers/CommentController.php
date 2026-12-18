<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Recipe;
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
    public function destroy(Comment $comment): CommentResource
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return new CommentResource($comment);
    }
}
