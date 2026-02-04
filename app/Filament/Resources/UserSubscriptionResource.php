<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserSubscriptionResource\Pages;
use App\Models\UserSubscription;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserSubscriptionResource extends Resource
{
    protected static ?string $model = UserSubscription::class;

    protected static ?string $slug = 'user-subscriptions';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-clipboard-document-list';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'User Management';
    }

    public static function getNavigationLabel(): string
    {
        return 'User Subscriptions';
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function getModelLabel(): string
    {
        return 'User Subscription';
    }

    public static function getPluralModelLabel(): string
    {
        return 'User Subscriptions';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'subscription']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaSection::make('User & Plan')
                    ->schema([
                        Forms\Components\TextInput::make('user.name')->label('User')->disabled(),
                        Forms\Components\TextInput::make('user.email')->label('Email')->disabled(),
                        Forms\Components\TextInput::make('plan_name')->label('Plan')->disabled(),
                        Forms\Components\TextInput::make('price')->prefix('$')->disabled(),
                        Forms\Components\TextInput::make('currency')->disabled(),
                        Forms\Components\TextInput::make('duration_days')->suffix('days')->disabled(),
                        Forms\Components\TextInput::make('songs_limit')
                            ->label('Listen limit')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => $state === null ? 'Unlimited' : (int) $state . ' songs'),
                    ])
                    ->columns(2),
                SchemaSection::make('Validity & Usage')
                    ->schema([
                        Forms\Components\DateTimePicker::make('purchase_date')->disabled(),
                        Forms\Components\DateTimePicker::make('expires_at')->disabled(),
                        Forms\Components\TextInput::make('listened_count')->label('Songs listened')->disabled(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('User')->searchable()->sortable()->formatStateUsing(fn ($state, $record) => $record->user?->name ?? $record->user?->email ?? '—'),
                Tables\Columns\TextColumn::make('user.email')->label('Email')->searchable()->toggleable(isToggledHiddenByDefault: true)->formatStateUsing(fn ($state) => $state ?? '—'),
                Tables\Columns\TextColumn::make('plan_name')->label('Plan')->searchable()->sortable()->badge(),
                Tables\Columns\TextColumn::make('price')->money('USD')->sortable()->formatStateUsing(fn ($state, $record) => (float) $state === 0.0 ? 'Free' : '$' . number_format((float) $state, 2)),
                Tables\Columns\TextColumn::make('purchase_date')->label('Purchase date')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('expires_at')->label('Expires')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('listened_count')->label('Listened')->sortable()->alignCenter(),
                Tables\Columns\TextColumn::make('songs_limit')->label('Limit')->sortable()->formatStateUsing(fn ($state) => $state === null ? '∞' : (int) $state)->alignCenter(),
                Tables\Columns\IconColumn::make('active')->label('Active')->getStateUsing(fn (UserSubscription $record): bool => $record->isActive())->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name ?? $record->email ?? 'User #' . $record->id)
                    ->searchable()
                    ->preload()
                    ->label('User'),
                Tables\Filters\Filter::make('active')->label('Active only')->query(fn ($query) => $query->active()),
            ])
            ->actions([
                Actions\ViewAction::make(),
            ])
            ->defaultSort('purchase_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserSubscriptions::route('/'),
            'view' => Pages\ViewUserSubscription::route('/{record}'),
        ];
    }
}
