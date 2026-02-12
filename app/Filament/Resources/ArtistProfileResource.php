<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArtistProfileResource\Pages;
use App\Models\ArtistProfile;
use App\Models\User;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ArtistProfileResource extends Resource
{
    protected static ?string $model = ArtistProfile::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-user-circle';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'User Management';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled()
                    ->dehydrated()
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name ?? "User #{$record->id}"),
                Forms\Components\TextInput::make('artist_name')
                    ->required()
                    ->maxLength(255)
                    ->disabled()
                    ->dehydrated(),
                Forms\Components\Textarea::make('bio')
                    ->maxLength(2000)
                    ->disabled()
                    ->dehydrated(),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('artist-profiles')
                    ->disk('public')
                    ->visibility('public')
                    ->disabled()
                    ->dehydrated()
                    ->afterStateHydrated(function (Forms\Components\FileUpload $component, $state, $record) {
                        // Use raw original value to bypass accessor
                        if ($record && $record->exists) {
                            $rawValue = $record->getRawOriginal('image');
                            if ($rawValue) {
                                $component->state($rawValue);
                            }
                        }
                    }),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->required(),
                Forms\Components\Select::make('artist_type')
                    ->label('Artist Type')
                    ->options([
                        'normal' => 'Normal Artist (Requires admin approval for songs)',
                        'prime' => 'Prime Artist (Auto-approve songs)',
                    ])
                    ->default('normal')
                    ->required()
                    ->helperText('Prime artists can upload songs that are automatically approved. Normal artists require admin approval.')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),
                Forms\Components\Textarea::make('rejection_reason')
                    ->label('Rejection Reason')
                    ->maxLength(500)
                    ->visible(fn ($record) => $record && $record->status === 'rejected'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('artist_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('artist_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'prime' => 'success',
                        'normal' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Normal')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record && $record->status === 'pending')
                    ->action(function (ArtistProfile $record) {
                        // Set default artist_type to 'normal' if not set
                        $updateData = ['status' => 'approved'];
                        if (!$record->artist_type) {
                            $updateData['artist_type'] = 'normal';
                        }
                        $record->update($updateData);

                        // Update user to artist type
                        $user = $record->user;
                        $user->update([
                            'user_type' => 'artist',
                            'is_artist_approved' => true,
                        ]);
                    })
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArtistProfiles::route('/'),
            'edit' => Pages\EditArtistProfile::route('/{record}/edit'),
        ];
    }
}

