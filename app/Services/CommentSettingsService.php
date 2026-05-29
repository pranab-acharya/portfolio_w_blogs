<?php

namespace App\Services;

use App\Models\Post;
use Joaopaulolndev\FilamentGeneralSettings\Models\GeneralSetting;

class CommentSettingsService
{
    /**
     * Determine whether a new comment on the given post should be auto-approved.
     *
     * Precedence:
     *   1. Per-post override (auto_approve_comments = true on the Post model)
     *   2. Global setting   (more_configs.auto_approve_comments in GeneralSetting)
     *   3. Default          → false (manual moderation required)
     */
    public function shouldAutoApprove(Post $post): bool
    {
        // 1. Per-post override takes highest priority
        if ($post->auto_approve_comments) {
            return true;
        }

        // 2. Fall back to the global General Settings value
        $settings = GeneralSetting::first();
        $moreConfigs = $settings?->more_configs ?? [];

        return (bool) ($moreConfigs['auto_approve_comments'] ?? false);
    }
}
