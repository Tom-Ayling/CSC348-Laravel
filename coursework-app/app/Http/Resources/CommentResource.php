<?php

namespace App\Http\Resources;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Comment
 */
class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $deleted = $this->trashed();

        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'deleted' => $deleted,
            // soft deleted comment's stay in the database but are not sent to the browser
            'comment_text' => $deleted ? null : $this->comment_text,
            'user' => $deleted || $this->user === null ? null : [
                'username' => $this->user->username,
                'profile' => ['display_name' => $this->user->profile?->display_name],
            ],
            'created_at' => $this->created_at?->diffForHumans(),
            'can' => [
                'update' => $request->user()?->can('update', $this->resource) ?? false,
                'delete' => $request->user()?->can('delete', $this->resource) ?? false,
            ],
            'replies' => $this->relationLoaded('replies')
                ? self::collection($this->replies)->resolve($request)
                : [],
        ];
    }
}
