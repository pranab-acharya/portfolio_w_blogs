<?php

namespace App\Notifications;

use App\Models\Post;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Post $post
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $localTime = $this->post->published_at?->format('M d, Y H:i T')
            ?? 'now';

        return FilamentNotification::make()
            ->success()
            ->title('🚀 Post Published')
            ->body("**\"{$this->post->title}\"** went live automatically at {$localTime}.")
            ->icon('heroicon-o-rocket-launch')
            ->iconColor('success')
            ->actions([
                NotificationAction::make('view_post')
                    ->label('View in Admin')
                    ->icon('heroicon-o-eye')
                    ->url(route('filament.admin.resources.posts.view', [
                        'record' => $this->post->id,
                    ]))
                    ->button()
                    ->markAsRead(),

                NotificationAction::make('view_live')
                    ->label('View Live Post')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(route('blog.show', ['slug' => $this->post->slug]))
                    ->openUrlInNewTab()
                    ->button()
                    ->outlined()
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}
