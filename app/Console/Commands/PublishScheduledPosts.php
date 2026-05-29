<?php

namespace App\Console\Commands;

use App\Enums\BlogStatus;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostPublishedNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish any scheduled posts whose publish time has arrived (UTC).';

    public function handle(): int
    {
        $now = Carbon::now()->utc();

        $posts = Post::where('status', BlogStatus::SCHEDULED)
            ->where('is_published', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->get();

        if ($posts->isEmpty()) {
            $this->info('No scheduled posts are due yet.');
            return self::SUCCESS;
        }

        $admins = User::all();

        foreach ($posts as $post) {
            $post->update([
                'status'       => BlogStatus::PUBLISHED,
                'is_published' => true,
            ]);

            // Notify all admin users that this post went live
            Notification::send($admins, new PostPublishedNotification($post));

            $localTime = $post->scheduled_at_local ?? $post->published_at->format('Y-m-d H:i T');
            $this->info("✓ Published: [{$post->id}] \"{$post->title}\" (was scheduled for {$localTime})");
        }

        $this->info("{$posts->count()} post(s) published successfully.");

        return self::SUCCESS;
    }
}

