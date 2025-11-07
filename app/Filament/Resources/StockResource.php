<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockResource\Pages;
use App\Filament\Resources\StockResource\RelationManagers;
use App\Models\Stock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockResource extends Resource
{
    protected static ?string $model = Stock::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Market Data';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Stock Information')
                    ->schema([
                        Forms\Components\TextInput::make('symbol')
                            ->required()
                            ->maxLength(10)
                            ->unique(ignoreRecord: true)
                            ->label('Stock Symbol'),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Company Name'),
                    ])->columns(2),
                
                Forms\Components\Section::make('Pricing Information')
                    ->schema([
                        Forms\Components\TextInput::make('current_price')
                            ->numeric()
                            ->required()
                            ->prefix('$')
                            ->label('Current Price'),
                        Forms\Components\TextInput::make('previous_close')
                            ->numeric()
                            ->required()
                            ->prefix('$')
                            ->label('Previous Close'),
                        Forms\Components\TextInput::make('change')
                            ->numeric()
                            ->prefix('$')
                            ->label('Change ($)'),
                        Forms\Components\TextInput::make('change_percent')
                            ->numeric()
                            ->suffix('%')
                            ->label('Change (%)'),
                        Forms\Components\TextInput::make('volume')
                            ->numeric()
                            ->required()
                            ->label('Volume'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('symbol')
                    ->searchable()
                    ->sortable()
                    ->label('Symbol'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Company'),
                Tables\Columns\TextColumn::make('current_price')
                    ->money('USD')
                    ->sortable()
                    ->color(fn ($record) => $record->change >= 0 ? 'success' : 'danger')
                    ->label('Price'),
                Tables\Columns\TextColumn::make('change')
                    ->money('USD')
                    ->color(fn ($record) => $record->change >= 0 ? 'success' : 'danger')
                    ->label('Change $'),
                Tables\Columns\TextColumn::make('change_percent')
                    ->suffix('%')
                    ->color(fn ($record) => $record->change_percent >= 0 ? 'success' : 'danger')
                    ->label('Change %'),
                Tables\Columns\TextColumn::make('volume')
                    ->numeric()
                    ->sortable()
                    ->label('Volume'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Last Updated'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('symbol')
                    ->multiple()
                    ->searchable()
                    ->label('Filter by Symbol'),
                Tables\Filters\Filter::make('gainers')
                    ->label('Gainers Only')
                    ->query(fn (Builder $query) => $query->where('change', '>', 0)),
                Tables\Filters\Filter::make('losers')
                    ->label('Losers Only')
                    ->query(fn (Builder $query) => $query->where('change', '<', 0)),
                Tables\Filters\Filter::make('high_volume')
                    ->label('High Volume (>1M)')
                    ->query(fn (Builder $query) => $query->where('volume', '>', 1000000)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('updatePrice')
                    ->label('Update Price')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn (Stock $record) => $record->updatePrice()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('updatePrices')
                        ->label('Update All Prices')
                        ->icon('heroicon-o-arrow-path')
                        ->action(fn ($records) => $records->each->updatePrice()),
                ]),
            ])
            ->defaultSort('current_price', 'desc')
            ->deferLoading();
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\PortfoliosRelationManager::class,
            // RelationManagers\TransactionsRelationManager::class,
            // RelationManagers\WatchlistsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStocks::route('/'),
            'create' => Pages\CreateStock::route('/create'),
            'view' => Pages\ViewStock::route('/{record}'),
            'edit' => Pages\EditStock::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['symbol', 'name'];
    }
}