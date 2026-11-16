<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data
        // A null user is a deleted account, deleted true is a soft deleted comment
        $comments = [
            'Baked Potato' => [
                [
                    'user' => 'moderator',
                    'comment_text' => 'Wow, I really love this recipe.',
                    'deleted' => false,
                    'replies' => [
                        [
                            'user' => 'member',
                            'comment_text' => "I'm glad you liked it",
                            'deleted' => false,
                            'replies' => [],
                        ],
                    ],
                ],
                [
                    'user' => null,
                    'comment_text' => 'I hate potatoes',
                    'deleted' => false,
                    'replies' => [
                        ['user' => 'admin', 'comment_text' => 'I hope you find a recipe you do like', 'deleted' => false, 'replies' => []],
                        [
                            'user' => 'member',
                            'comment_text' => 'Then why are you on a baked potato recipe?',
                            'deleted' => true,
                            'replies' => [
                                ['user' => 'moderator', 'comment_text' => 'Please keep comments friendly.', 'deleted' => false, 'replies' => []],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($comments as $title => $recipeComments) {
            $recipe = Recipe::where('title', $title)->firstOrFail();

            foreach ($recipeComments as $data) {
                $this->createComment($recipe, $data);
            }
        }
    }

    /**
     * Create a comment and its replies. Replies must also reference their parents recipe as this relationship cannot be enforced at a db level.
     */
    private function createComment(Recipe $recipe, array $data, ?Comment $parent = null): void
    {
        $comment = $recipe->comments()->withTrashed()->firstOrNew([ // withTrashed so a soft deleted comment is found again if rerun
            'parent_id' => $parent?->id,                            // null for a top level comment
            'comment_text' => $data['comment_text'],
        ]);

        $comment->user()->associate(
            $data['user'] ? User::where('username', $data['user'])->firstOrFail() : null // null represents a deleted account
        );

        $comment->deleted_at = $data['deleted'] ? now() : null; // Soft deleted so its replies stay
        $comment->save();

        foreach ($data['replies'] as $reply) {
            $this->createComment($recipe, $reply, $comment);
        }
    }
}
