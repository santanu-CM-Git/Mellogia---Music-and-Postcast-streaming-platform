<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PodcastResource\Pages;
use App\Models\Podcast;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PodcastResource extends Resource
{
    protected static ?string $model = Podcast::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-microphone';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Music Management';
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->disabled(),
            ]);
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make('Podcast Details')
                    ->schema([
                        Infolists\Components\ImageEntry::make('image')
                            ->label('Cover Image')
                            ->height(200)
                            ->getStateUsing(fn ($record) => $record->getRawOriginal('image') ? asset('storage/' . $record->getRawOriginal('image')) : null)
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('title')
                            ->label('Title')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('artist.artist_name')
                            ->label('Artist'),
                        Infolists\Components\TextEntry::make('category.name')
                            ->label('Category')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('label')
                            ->label('Label')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('description')
                            ->label('Description')
                            ->default('N/A')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('price')
                            ->label('Price')
                            ->formatStateUsing(fn ($state) => $state > 0 ? '₹' . number_format($state, 2) : 'Free'),
                        Infolists\Components\TextEntry::make('release_date')
                            ->label('Release Date')
                            ->date()
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                    ])->columns(2),

                Section::make('Video File')
                    ->schema([
                        Infolists\Components\ViewEntry::make('video_player')
                            ->label('')
                            ->view('filament.infolists.video-player')
                            ->getStateUsing(fn ($record) => $record->getRawOriginal('video_file') ? asset('storage/' . $record->getRawOriginal('video_file')) : null)
                            ->columnSpanFull(),
                    ]),

                Section::make('Status')
                    ->schema([
                        Infolists\Components\IconEntry::make('is_public')
                            ->label('Public')
                            ->boolean(),
                    ])->columns(2),

                Section::make('Statistics')
                    ->schema([
                        Infolists\Components\TextEntry::make('likes_count')
                            ->label('Likes')
                            ->getStateUsing(fn ($record) => $record->likesCount()),
                        Infolists\Components\TextEntry::make('purchases_count')
                            ->label('Purchases')
                            ->getStateUsing(fn ($record) => $record->purchases()->count()),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Cover')
                    ->getStateUsing(fn ($record) => $record->getRawOriginal('image') ? asset('storage/' . $record->getRawOriginal('image')) : null)
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('artist.artist_name')
                    ->label('Artist')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->formatStateUsing(fn ($state) => $state > 0 ? '₹' . number_format($state, 2) : 'Free')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean(),
                Tables\Columns\TextColumn::make('release_date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('artist_id')
                    ->relationship('artist', 'artist_name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_public')
                    ->label('Public'),
                Tables\Filters\Filter::make('paid')
                    ->label('Paid Only')
                    ->query(fn ($query) => $query->where('price', '>', 0)),
                Tables\Filters\Filter::make('free')
                    ->label('Free Only')
                    ->query(fn ($query) => $query->where('price', '<=', 0)),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\Action::make('toggle_public')
                    ->label(fn ($record) => $record->is_public ? 'Make Private' : 'Make Public')
                    ->icon(fn ($record) => $record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color('warning')
                    ->action(function ($record) {
                        $record->update(['is_public' => !$record->is_public]);
                    })
                    ->requiresConfirmation(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPodcasts::route('/'),
            'view' => Pages\ViewPodcast::route('/{record}'),
        ];
    }
}
