<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Models\Subscription;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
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

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaSection::make('Plan details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. Free, Gold, Platinum'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(2),
                    ])
                    ->columns(1),
                SchemaSection::make('Price & listen limit')
                    ->description('Price varies by how many songs the user can listen to.')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('$')
                            ->default(0)
                            ->helperText('Use 0 for Free plan.'),
                        Forms\Components\TextInput::make('songs_limit')
                            ->label('Listen limit (songs)')
                            ->numeric()
                            ->nullable()
                            ->minValue(1)
                            ->integer()
                            ->placeholder('e.g. 25, 100. Leave empty for unlimited')
                            ->helperText('Max number of songs user can listen to. Leave empty = unlimited. You can change this anytime.'),
                        Forms\Components\TextInput::make('duration')
                            ->label('Duration')
                            ->default(30)
                            ->readOnly()
                            ->dehydrated()
                            ->dehydrateStateUsing(fn () => 30)
                            ->suffix('days')
                            ->helperText('Static: 30 days (1 month). Not editable.'),
                    ])
                    ->columns(3),
                Forms\Components\TextInput::make('trial_days')
                    ->numeric()
                    ->default(0)
                    ->hidden(),
                Forms\Components\TagsInput::make('features')
                    ->hidden(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => $record->price == 0 ? 'Free' : '$' . number_format($state, 2)),
                Tables\Columns\TextColumn::make('songs_limit')
                    ->label('Listen limit')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state === null ? 'Unlimited' : (int) $state . ' songs')
                    ->badge()
                    ->color(fn ($state) => $state === null ? 'success' : ($state <= 25 ? 'gray' : 'warning')),
                Tables\Columns\TextColumn::make('duration')
                    ->badge()
                    ->formatStateUsing(function ($state): string {
                        $number = (int) $state;
                        if ($number > 0) {
                            return $number . ($number == 1 ? ' day' : ' days');
                        }
                        $state = strtolower(trim((string) $state));
                        if (preg_match('/(\d+)/', $state, $matches)) {
                            $number = (int) $matches[1];
                            return $number . ($number == 1 ? ' day' : ' days');
                        }
                        return ucfirst($state);
                    })
                    ->color('info'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Users')
                    ->sortable(),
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
