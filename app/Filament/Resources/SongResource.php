<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SongResource\Pages;
use App\Models\Song;
use Filament\Actions;
use Filament\Forms;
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

    public static function form(Schema $schema): Schema
    {
        $user = auth()->user();
        $isArtist = $user && $user->isArtist();

        return $schema
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('artist_id')
                    ->relationship('artist', 'artist_name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled(fn () => $isArtist)
                    ->default(fn () => $isArtist ? $user->artist?->id : null),
                Forms\Components\Select::make('album_id')
                    ->relationship('album', 'title', function ($query) use ($isArtist, $user) {
                        if ($isArtist) {
                            return $query->where('user_id', $user->id);
                        }
                        return $query;
                    })
                    ->searchable()
                    ->preload(),
                Forms\Components\FileUpload::make('file_path')
                    ->required()
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg'])
                    ->directory('songs')
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('cover_image')
                    ->image()
                    ->directory('song-covers')
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('duration')
                    ->numeric()
                    ->default(0)
                    ->label('Duration (seconds)'),
                Forms\Components\Textarea::make('lyrics')
                    ->rows(8)
                    ->maxLength(10000)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('details')
                    ->label('Details/Description')
                    ->rows(4)
                    ->maxLength(2000)
                    ->columnSpanFull(),
                Forms\Components\Select::make('languages')
                    ->relationship('languages', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->label('Languages')
                    ->helperText('Select one or more languages for this song'),
                Forms\Components\TagsInput::make('tags')
                    ->label('Tags')
                    ->placeholder('Type and press Enter to add tags (e.g., new, best, 2025)')
                    ->helperText('Add tags like: new, best, 2025, trending, etc.')
                    ->separator(',')
                    ->splitKeys(['Tab', ',']),
                Forms\Components\Select::make('genre_id')
                    ->relationship('genre', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Genre'),
                Forms\Components\Toggle::make('is_public')
                    ->label('Public')
                    ->helperText('If enabled, song will be visible to all users. If disabled, only you can see it.')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('artist.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('album.title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Duration')
                    ->formatStateUsing(fn ($state) => gmdate('i:s', (int) ($state ?? 0)))
                    ->sortable(),
                Tables\Columns\TextColumn::make('languages.name')
                    ->label('Languages')
                    ->badge()
                    ->separator(',')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('tags')
                    ->label('Tags')
                    ->badge()
                    ->separator(',')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('language')
                    ->label('Language (Legacy)')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->searchable()
                    ->sortable()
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
                Tables\Filters\SelectFilter::make('category')
                    ->options(\App\Models\Category::getOptions())
                    ->label('Category'),
                Tables\Filters\SelectFilter::make('languages')
                    ->relationship('languages', 'name')
                    ->label('Language')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('language')
                    ->label('Language (Legacy)'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record && $record->approval_status === 'pending')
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
                    ->visible(fn ($record) => $record && $record->approval_status === 'pending')
                    ->action(function ($record) {
                        $record->update([
                            'approval_status' => 'rejected',
                            'is_public' => false,
                        ]);
                    })
                    ->requiresConfirmation()
                    ->tooltip('Reject song and keep it private'),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSongs::route('/'),
            'create' => Pages\CreateSong::route('/create'),
            'edit' => Pages\EditSong::route('/{record}/edit'),
        ];
    }
}
