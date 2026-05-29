<?php

namespace App\Http\Controllers;

use App\Enums\CommentStatus;
use App\Models\Comment;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;

class CommentModerationController extends Controller
{
    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => CommentStatus::APPROVED]);

        Notification::make()
            ->success()
            ->title('Comment Approved')
            ->body("The comment by **{$comment->guest_name}** is now visible on the blog.")
            ->send();

        return redirect()->route('filament.admin.resources.posts.view', ['record' => $comment->post_id]);
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => CommentStatus::REJECTED]);

        Notification::make()
            ->warning()
            ->title('Comment Rejected')
            ->body("The comment by **{$comment->guest_name}** has been rejected.")
            ->send();

        return redirect()->route('filament.admin.resources.posts.view', ['record' => $comment->post_id]);
    }
}
