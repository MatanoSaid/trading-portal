<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WatchlistResource\Pages;
use App\Models\Watchlist;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WatchlistResource extends Resource
{
    protected static ?string $model = Watchlist::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    
    protected static ?string $navigationGroup = 'Trading';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn (User $record) => "{$record->name} ({$record->email})"),
                Forms\Components\Select::make('stock_id')
                    ->relationship('stock', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->symbol} - {$record->name}"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock.symbol')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock.name')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('stock.current_price')
                    ->label('Current Price')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock.change_percent')
                    ->label('Change %')
                    ->suffix('%')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state >= 0 ? "+$state" : $state)
                    ->color(fn ($state) => $state >= 0 ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('stock_id')
                    ->relationship('stock', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWatchlists::route('/'),
            'create' => Pages\CreateWatchlist::route('/create'),
            'edit' => Pages\EditWatchlist::route('/{record}/edit'),
        ];
    }
}