<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlbumResource\Pages;
use App\Models\Album;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-rectangle-stack';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Music Management';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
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
                Section::make('Album Details')
                    ->schema([
                        Infolists\Components\ImageEntry::make('cover_image')
                            ->label('Cover Image')
                            ->height(200)
                            ->getStateUsing(fn ($record) => $record->getRawOriginal('cover_image') ? asset('storage/' . $record->getRawOriginal('cover_image')) : null)
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('title')
                            ->label('Title')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('artist.artist_name')
                            ->label('Artist'),
                        Infolists\Components\TextEntry::make('description')
                            ->label('Description')
                            ->default('N/A')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('release_date')
                            ->label('Release Date')
                            ->date()
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Uploaded By')
                            ->default('N/A'),
                    ])->columns(2),

                Section::make('Status')
                    ->schema([
                        Infolists\Components\TextEntry::make('approval_status')
                            ->label('Approval Status')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'approved' => 'success',
                                'pending' => 'warning',
                                'rejected' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Pending'),
                        Infolists\Components\IconEntry::make('is_public')
                            ->label('Public')
                            ->boolean(),
                    ])->columns(2),

                Section::make('Songs in this Album')
                    ->schema([
                        Infolists\Components\ViewEntry::make('songs_list')
                            ->label('')
                            ->view('filament.infolists.album-songs')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->getStateUsing(fn ($record) => $record->getRawOriginal('cover_image') ? asset('storage/' . $record->getRawOriginal('cover_image')) : null)
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('artist.artist_name')
                    ->label('Artist')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('release_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('songs_count')
                    ->counts('songs')
                    ->label('Songs'),
                Tables\Columns\TextColumn::make('approval_status')
                    ->label('Approval')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Pending'),
                Tables\Columns\IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Created By')
                    ->searchable()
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
                Tables\Filters\SelectFilter::make('approval_status')
                    ->label('Approval Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
                Tables\Filters\TernaryFilter::make('is_public')
                    ->label('Public'),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record && $record->approval_status !== 'approved')
                    ->action(function ($record) {
                        $record->update([
                            'approval_status' => 'approved',
                            'is_public' => true,
                        ]);
                    })
                    ->requiresConfirmation(),
                Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record && $record->approval_status !== 'rejected')
                    ->action(function ($record) {
                        $record->update([
                            'approval_status' => 'rejected',
                            'is_public' => false,
                        ]);
                    })
                    ->requiresConfirmation(),
                Actions\Action::make('toggle_public')
                    ->label(fn ($record) => $record->is_public ? 'Make Private' : 'Make Public')
                    ->icon(fn ($record) => $record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color('warning')
                    ->visible(fn ($record) => $record && $record->approval_status === 'approved')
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
            'index' => Pages\ListAlbums::route('/'),
            'view' => Pages\ViewAlbum::route('/{record}'),
        ];
    }
}
