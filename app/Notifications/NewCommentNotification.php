<?php

namespace App\Notifications;

use App\Enums\CommentStatus;
use App\Models\Comment;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Comment $comment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $postViewUrl = route('filament.admin.resources.posts.view', [
            'record' => $this->comment->post_id,
        ]);

        return FilamentNotification::make()
            ->title('💬 New Comment Pending Approval')
            ->body(
                "**{$this->comment->guest_name}** commented on \"{$this->comment->post->title}\"\n\n" .
                "_{$this->comment->comment}_"
            )
            ->icon('heroicon-o-chat-bubble-left-ellipsis')
            ->iconColor('warning')
            ->actions([
                NotificationAction::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->button()
                    ->url(route('filament.admin.resources.posts.comments.approve', [
                        'comment' => $this->comment->id,
                    ]))
                    ->markAsRead(),

                NotificationAction::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->button()
                    ->url(route('filament.admin.resources.posts.comments.reject', [
                        'comment' => $this->comment->id,
                    ]))
                    ->markAsRead(),

                NotificationAction::make('view')
                    ->label('View Post')
                    ->icon('heroicon-o-eye')
                    ->url($postViewUrl)
                    ->button()
                    ->outlined()
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}
