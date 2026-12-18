<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentReplied extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance
     */
    public function __construct(private Comment $reply) {}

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
        $recipe = $this->reply->recipe;

        return (new MailMessage)
            ->subject("New reply to your comment on {$recipe->title}")
            ->line("{$this->reply->user->username} replied to your comment.")
            ->action('View reply', route('recipes.show', $recipe).'#comment-'.$this->reply->id);
    }
}
