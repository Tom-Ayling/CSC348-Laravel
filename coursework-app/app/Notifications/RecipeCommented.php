<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecipeCommented extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance
     */
    public function __construct(private Comment $comment) {}

    /**
     * Get the notification's delivery channels
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification
     */
    public function toMail(object $notifiable): MailMessage
    {
        $recipe = $this->comment->recipe;

        return (new MailMessage)
            ->subject("New comment on {$recipe->title}")
            ->line("{$this->comment->user->username} commented on your recipe.")
            ->action('View comment', route('recipes.show', $recipe).'#comment-'.$this->comment->id);
    }
}
