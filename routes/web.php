<?php

use App\Http\Controllers\CommentModerationController;
use App\Livewire\About;
use App\Livewire\Blog\Index;
use App\Livewire\Blog\Show;
use Illuminate\Support\Facades\Route;

Route::get('/', Index::class)->name('blog.index');
Route::get('/blog/{slug}', Show::class)->name('blog.show');
Route::get('/about', About::class)->name('about');

// Admin comment moderation routes (used by notification bell actions)
Route::middleware(['web', 'auth'])->prefix('admin/comments')->group(function () {
    Route::get('/{comment}/approve', [CommentModerationController::class, 'approve'])
        ->name('filament.admin.resources.posts.comments.approve');
    Route::get('/{comment}/reject', [CommentModerationController::class, 'reject'])
        ->name('filament.admin.resources.posts.comments.reject');
});
