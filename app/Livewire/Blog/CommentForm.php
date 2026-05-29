<?php

namespace App\Livewire\Blog;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewCommentNotification;
use App\Services\CommentSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CommentForm extends Component
{
    public int $postId;
    public ?int $parentId = null;
    public bool $showForm = false;

    #[Validate('required|min:2|max:100')]
    public string $guest_name = '';

    #[Validate('required|email|max:255')]
    public string $guest_email = '';

    #[Validate('required|min:3|max:1000')]
    public string $comment = '';

    public function mount(int $postId, ?int $parentId = null): void
    {
        $this->postId   = $postId;
        $this->parentId = $parentId;
        $this->showForm = is_null($parentId); // Show main form, hide reply forms initially
    }

    public function toggleForm(): void
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->reset(['guest_name', 'guest_email', 'comment']);
            $this->resetValidation();
        }
    }

    public function submitComment(): void
    {
        $this->validate();

        $post       = Post::findOrFail($this->postId);
        $autoApprove = app(CommentSettingsService::class)->shouldAutoApprove($post);

        $comment = Comment::create([
            'post_id'    => $this->postId,
            'parent_id'  => $this->parentId,
            'guest_name' => $this->guest_name,
            'guest_email'=> $this->guest_email,
            'comment'    => $this->comment,
            'status'     => $autoApprove ? CommentStatus::APPROVED : CommentStatus::PENDING,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        if ($autoApprove) {
            // Comment is live immediately — no notification needed
            session()->flash('comment_success', 'Your comment has been posted.');
        } else {
            // Notify all admin users so they can moderate
            $users = \App\Models\User::all();
            Notification::send($users, new NewCommentNotification($comment));

            session()->flash('comment_success', 'Thank you! Your comment has been submitted and is awaiting approval.');
        }

        $this->reset(['guest_name', 'guest_email', 'comment']);
        $this->resetValidation();

        if ($this->parentId) {
            $this->showForm = false;
        }

        $this->dispatch('comment-submitted');
    }

    public function render(): View
    {
        return view('livewire.blog.comment-form');
    }
}
