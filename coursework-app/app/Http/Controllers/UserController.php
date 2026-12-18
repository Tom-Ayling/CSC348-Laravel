<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function show(User $user)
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
        $recipes = $user->recipes()
            ->visible()
            ->forCard()
            ->latest()
            ->orderByDesc('id')
            ->paginate(6, pageName: 'recipes_page')
            ->withQueryString();

        return ['profile' => $profile, 'recipes' => $recipes];
    }
}
