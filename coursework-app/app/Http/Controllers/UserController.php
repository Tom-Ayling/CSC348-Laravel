<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function show(User $user): Response
    {
        $user->load('profile');

        $profile = [
            'username' => $user->username,
            'display_name' => $user->profile?->display_name ?? $user->username,
            'avatar_url' => $user->profile?->avatar_url,
            'location' => $user->profile?->location,
            'bio' => $user->profile?->bio,
            'joined' => $user->created_at?->format('F Y'),
        ];

        return Inertia::render('users/Show', [
            'profile' => $profile,

            // Closures so a partial reload only runs the query it asked for
            'recipes' => fn () => $user->recipes()
                ->visible()
                ->forCard()
                ->latest()
                ->orderByDesc('id')
                ->paginate(6, pageName: 'recipes_page')
                ->withQueryString(),

            'comments' => fn () => $user->comments()
                ->whereHas('recipe', fn ($query) => $query->visible())
                ->with('recipe:id,title,url_slug')
                ->latest()
                ->orderByDesc('id')
                ->paginate(10, pageName: 'comments_page')
                ->withQueryString()
                ->through(fn (Comment $comment) => [
                    'id' => $comment->id,
                    'comment_text' => $comment->comment_text,
                    'is_reply' => $comment->parent_id !== null,
                    'created_at' => $comment->created_at->diffForHumans(),
                    'recipe' => [
                        'title' => $comment->recipe->title,
                        'url_slug' => $comment->recipe->url_slug,
                    ],
                ]),
        ]);
    }
}
