<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestTransactions extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Recent Transactions';
    protected static ?string $description = 'Latest 10 buy/sell activities';
    
    // ADD THESE TWO LINES FOR COLLAPSIBLE FUNCTIONALITY:
    protected static bool $isCollapsible = true;
    protected static ?bool $isCollapsed = false;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::with(['user', 'stock'])
                    ->latest('transaction_date')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Investor')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('stock.symbol')
                    ->label('Symbol')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('stock.name')
                    ->label('Company')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'buy' => 'success',
                        'sell' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'buy' => 'heroicon-o-arrow-up',
                        'sell' => 'heroicon-o-arrow-down',
                        default => 'heroicon-o-question-mark-circle',
                    }),
                    
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => number_format($state)),
                    
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('total')
                    ->money('USD')
                    ->sortable()
                    ->color(fn ($record) => $record->type === 'buy' ? 'danger' : 'success')
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('transaction_date')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->label('Date/Time'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->emptyStateHeading('No transactions yet')
            ->emptyStateDescription('Once you make transactions, they will appear here.')
            ->emptyStateIcon('heroicon-o-banknotes');
    }

    public static function canView(): bool
    {
        return Transaction::count() > 0;
    }
}