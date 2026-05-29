<?php

return [
    'show_application_tab'      => true,
    'show_logo_and_favicon'     => true,
    'show_analytics_tab'        => true,
    'show_seo_tab'              => true,
    'show_email_tab'            => false,
    'show_social_networks_tab'  => true,
    'expiration_cache_config_time' => 60,

    // ── Custom tabs ──────────────────────────────────────────────────────────
    'show_custom_tabs' => true,
    'custom_tabs' => [
        'blog_settings' => [
            'label'   => 'Blog Settings',
            'icon'    => 'heroicon-o-pencil-square',
            'columns' => 1,
            'fields'  => [
                'auto_approve_comments' => [
                    'type'     => 'boolean',
                    'label'    => 'Auto-approve all comments globally',
                    'required' => false,
                    'rules'    => [],
                ],
            ],
        ],
    ],
];
