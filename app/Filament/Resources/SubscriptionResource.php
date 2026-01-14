<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Models\Subscription;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-credit-card';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'User Management';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Forms\Components\TextInput::make('duration')
                    ->label('Duration (days)')
                    ->required()
                    ->numeric()
                    ->placeholder('e.g., 15, 30, 45, 90')
                    ->helperText('Enter number of days only. Examples: 15, 30, 45, 90')
                    ->default(30)
                    ->suffix('days')
                    ->suffixAction(
                        Actions\Action::make('help')
                            ->icon('heroicon-o-question-mark-circle')
                            ->tooltip('Enter only the number of days. For example: 15, 30, 45, 90')
                    ),
                Forms\Components\TextInput::make('trial_days')
                    ->label('Trial Days')
                    ->numeric()
                    ->default(15)
                    ->helperText('Number of free trial days for new users'),
                Forms\Components\TagsInput::make('features')
                    ->placeholder('Add feature'),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->badge()
                    ->formatStateUsing(function ($state): string {
                        // If it's a number, display as days
                        $number = (int) $state;
                        if ($number > 0) {
                            return $number . ($number == 1 ? ' day' : ' days');
                        }
                        
                        // Fallback: try to parse if it's a string format
                        $state = strtolower(trim((string) $state));
                        $state = str_replace('_', ' ', $state);
                        
                        if (preg_match('/(\d+)\s*(day|days)/i', $state, $matches)) {
                            $number = (int) $matches[1];
                            return $number . ($number == 1 ? ' day' : ' days');
                        }
                        
                        // Extract just the number if it's a pure number string
                        if (preg_match('/(\d+)/', $state, $matches)) {
                            $number = (int) $matches[1];
                            return $number . ($number == 1 ? ' day' : ' days');
                        }
                        
                        return ucfirst($state);
                    })
                    ->color('warning'),
                Tables\Columns\TextColumn::make('trial_days')
                    ->label('Trial Days')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Users'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptions::route('/'),
            'create' => Pages\CreateSubscription::route('/create'),
            'edit' => Pages\EditSubscription::route('/{record}/edit'),
        ];
    }
}
