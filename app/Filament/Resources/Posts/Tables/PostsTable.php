<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\BlogStatus;
use App\Models\Post;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) <= $column->getCharacterLimit() ? null : $state;
                    })
                    ->searchable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('Scheduled / Published')
                    ->formatStateUsing(function ($state, Post $record) {
                        if (!$state) return '—';

                        if ($record->status === BlogStatus::SCHEDULED) {
                            // Show in local timezone
                            $tz    = $record->schedule_timezone ?? 'UTC';
                            $local = $state->timezone($tz)->format('M d, Y H:i');
                            return "{$local} ({$tz})";
                        }

                        return $state->format('M d, Y');
                    })
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('schedule_timezone')
                    ->label('Timezone')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('slug')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(BlogStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
