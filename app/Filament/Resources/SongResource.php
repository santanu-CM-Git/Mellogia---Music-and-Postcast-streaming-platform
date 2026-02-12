<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SongResource\Pages;
use App\Models\Song;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SongResource extends Resource
{
    protected static ?string $model = Song::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-speaker-wave';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Music Management';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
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
                Section::make('Song Details')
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
                        Infolists\Components\TextEntry::make('album.title')
                            ->label('Album')
                            ->default('No Album'),
                        Infolists\Components\TextEntry::make('duration')
                            ->label('Duration')
                            ->getStateUsing(fn ($record) => $record->getRawOriginal('duration') ?? '00:00:00'),
                        Infolists\Components\TextEntry::make('plays_count')
                            ->label('Total Plays')
                            ->numeric(),
                        Infolists\Components\TextEntry::make('genre.name')
                            ->label('Genre')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('language.name')
                            ->label('Language')
                            ->badge()
                            ->default('N/A'),
                    ])->columns(2),

                Section::make('Audio Player')
                    ->schema([
                        Infolists\Components\ViewEntry::make('audio_url')
                            ->label('')
                            ->getStateUsing(fn ($record) => $record->getRawOriginal('file_path') ? asset('storage/' . $record->getRawOriginal('file_path')) : null)
                            ->view('filament.infolists.audio-player')
                            ->columnSpanFull(),
                    ]),

                Section::make('Status')
                    ->schema([
                        Infolists\Components\TextEntry::make('approval_status')
                            ->label('Approval Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'approved' => 'success',
                                'pending' => 'warning',
                                'rejected' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Pending'),
                        Infolists\Components\IconEntry::make('is_public')
                            ->label('Public')
                            ->boolean(),
                        Infolists\Components\IconEntry::make('is_explicit')
                            ->label('Explicit')
                            ->boolean(),
                    ])->columns(3),

                Section::make('Lyrics')
                    ->schema([
                        Infolists\Components\TextEntry::make('lyrics')
                            ->label('')
                            ->markdown()
                            ->default('No lyrics available')
                            ->columnSpanFull(),
                    ])->collapsible(),

                Section::make('Additional Info')
                    ->schema([
                        Infolists\Components\TextEntry::make('details')
                            ->label('Description')
                            ->default('N/A')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('contributors')
                            ->label('Contributors')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('song_writers')
                            ->label('Song Writers')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('musicians')
                            ->label('Musicians')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('copyright_info')
                            ->label('Copyright')
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('release_date')
                            ->label('Release Date')
                            ->date()
                            ->default('N/A'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Uploaded At')
                            ->dateTime(),
                    ])->columns(2)->collapsible(),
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
                Tables\Columns\TextColumn::make('album.title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Duration')
                    ->getStateUsing(fn ($record) => $record->getRawOriginal('duration') ?? '00:00:00')
                    ->sortable(),
                Tables\Columns\TextColumn::make('language.name')
                    ->label('Language')
                    ->badge()
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('approval_status')
                    ->label('Approval')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Pending'),
                Tables\Columns\IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean(),
                Tables\Columns\TextColumn::make('plays_count')
                    ->label('Plays')
                    ->sortable(),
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
                Tables\Filters\SelectFilter::make('language_id')
                    ->relationship('language', 'name')
                    ->label('Language')
                    ->searchable()
                    ->preload(),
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
                    ->requiresConfirmation()
                    ->tooltip('Approve song and make it public'),
                Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record && $record->approval_status !== 'rejected')
                    ->action(function ($record) {
                        $record->update([
                            'approval_status' => 'rejected',
                            'is_public' => false,
                            'album_id' => null,
                        ]);
                    })
                    ->requiresConfirmation()
                    ->tooltip('Reject song, make private and remove from album'),
                Actions\Action::make('toggle_public')
                    ->label(fn ($record) => $record->is_public ? 'Make Private' : 'Make Public')
                    ->icon(fn ($record) => $record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color('warning')
                    ->visible(fn ($record) => $record && $record->approval_status === 'approved')
                    ->action(function ($record) {
                        $data = ['is_public' => !$record->is_public];
                        if ($record->is_public) {
                            $data['album_id'] = null;
                        }
                        $record->update($data);
                    })
                    ->requiresConfirmation()
                    ->tooltip('Toggle public/private visibility'),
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
            'index' => Pages\ListSongs::route('/'),
            'view' => Pages\ViewSong::route('/{record}'),
        ];
    }
}
