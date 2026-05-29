<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\BlogStatus;
use App\Models\Tag;
use Carbon\Carbon;
use Carbon\CarbonTimeZone;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    /**
     * Build a grouped list of PHP timezones for the select.
     * Format: [ 'Region' => [ 'Zone/City' => 'Zone/City (UTC+05:30)', ... ] ]
     */
    public static function timezoneOptions(): array
    {
        $grouped = [];

        foreach (timezone_identifiers_list() as $tz) {
            try {
                $offset = Carbon::now(new CarbonTimeZone($tz))->format('P');
                $label = "{$tz} (UTC{$offset})";
                $region = str_contains($tz, '/') ? explode('/', $tz)[0] : 'Other';
                $grouped[$region][$tz] = $label;
            } catch (\Throwable) {
                // skip invalid identifiers
            }
        }

        ksort($grouped);
        return $grouped;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state)))
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->live()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('excerpt')
                    ->columnSpanFull()
                    ->required(),

                RichEditor::make('content')
                    ->columnSpanFull()
                    ->required(),

                FileUpload::make('image')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('post_images')
                    ->columnSpanFull(),

                Select::make('tags')
                    ->relationship('tags', 'name')
                    ->preload()
                    ->searchable()
                    ->multiple()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('description'),
                    ])
                    ->createOptionUsing(fn(array $data) => Tag::create($data)->getKey())
                    ->columnSpanFull(),

                // ── Publish Status ────────────────────────────────────────────
                Select::make('status')
                    ->options(BlogStatus::class)
                    ->default(BlogStatus::PUBLISHED)
                    ->live()               // fires on every selection change
                    ->required()
                    ->columnSpanFull(),

                // ── Timezone selector (visible only when status = scheduled) ──
                Select::make('schedule_timezone')
                    ->label('Timezone')
                    ->options(self::timezoneOptions())
                    ->default(null)          // default set client-side via browser timezone
                    ->placeholder('Detecting browser timezone...')
                    ->searchable()
                    ->live()
                    ->required(fn(Get $get): bool => $get('status') === BlogStatus::SCHEDULED)
                    ->visible(fn(Get $get): bool => $get('status') === BlogStatus::SCHEDULED)
                    ->helperText(
                        fn(Get $get): ?string => filled($get('schedule_timezone'))
                        ? 'UTC offset: ' . Carbon::now($get('schedule_timezone'))->format('P')
                        : null
                    )
                    // Detect the browser timezone and pre-fill this field on first load
                    ->extraAttributes([
                        'x-init' => "
                            \$nextTick(() => {
                                const current = \$wire.get('data.schedule_timezone');
                                if (!current) {
                                    const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                                    \$wire.set('data.schedule_timezone', tz);
                                }
                            });
                        ",
                    ]),

                // ── Date & Time picker (visible only when status = scheduled) ─
                DateTimePicker::make('published_at')
                    ->label('Publish Date & Time')
                    ->seconds(false)
                    ->minutesStep(5)
                    ->native(false)
                    ->displayFormat('D, M d Y  H:i')
                    ->minDate(now())         // disable all past dates
                    ->required(fn(Get $get): bool => $get('status') === BlogStatus::SCHEDULED)
                    ->visible(fn(Get $get): bool => $get('status') === BlogStatus::SCHEDULED)
                    ->helperText(
                        fn(Get $get): string => filled($get('schedule_timezone'))
                        ? "Pick a future date & time in {$get('schedule_timezone')} — stored as UTC."
                        : 'Select a timezone first.'
                    )
                    ->live()
                    ->afterStateUpdated(function (?string $state, Get $get, Set $set): void {
                        // Convert the admin-picked local time → UTC before saving
                        if ($state && filled($get('schedule_timezone'))) {
                            try {
                                $utc = Carbon::parse($state, $get('schedule_timezone'))->utc();
                                $set('published_at', $utc->format('Y-m-d H:i:s'));
                            } catch (\Throwable) {
                                // leave as-is if parsing fails
                            }
                        }
                    }),

                // ── Comment Moderation ────────────────────────────────────────
                Toggle::make('auto_approve_comments')
                    ->label('Auto-approve comments on this post')
                    ->helperText('When enabled, new comments are published immediately without moderation — overrides the global setting.')
                    ->onColor('success')
                    ->offColor('gray')
                    ->columnSpanFull(),
            ]);
    }
}
