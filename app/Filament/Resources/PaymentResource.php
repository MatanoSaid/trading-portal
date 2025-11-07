<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\Tables\PhoneColumn;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Payments';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'payer_name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('payer_name')
                ->label('Payer Name')
                ->required()
                ->maxLength(255),

            PhoneInput::make('phone_number')
                ->label('Phone Number')
                ->placeholder('+2547xxxxxxx')
                ->required()
                ->separateDialCode()
                ->initialCountry('KE'),

            Forms\Components\TextInput::make('amount')
                ->label('Amount (KES)')
                ->numeric()
                ->minValue(1)
                ->required(),

            Forms\Components\Select::make('status')
                ->default('pending')
                ->options([
                    'pending' => 'Pending',
                    'paid'    => 'Paid',
                    'failed'  => 'Failed',
                ])
                ->native(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payer_name')
                    ->label('Payer')
                    ->sortable()
                    ->searchable(),

                PhoneColumn::make('phone_number')
                    ->label('Phone')
                    ->displayFormat(PhoneInputNumberType::INTERNATIONAL),

                Tables\Columns\TextColumn::make('amount')
                    ->money('KES')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'pending' => 'warning',
                        'paid'    => 'success',
                        'failed'  => 'danger',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Created'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('payNow')
                    ->label('Pay Now')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $mpesa = new \App\Services\MpesaService();

                        // Normalize phone to 2547XXXXXXX
                        $phone = preg_replace('/\D+/', '', $record->phone_number);
                        if (str_starts_with($phone, '0')) {
                            $phone = '254' . substr($phone, 1);
                        } elseif (str_starts_with($phone, '7')) {
                            $phone = '254' . $phone;
                        }

                        $response = $mpesa->stkPush(
                            $phone,
                            $record->amount,
                            "PAYMENT-{$record->id}"
                        );

                        if (isset($response['CheckoutRequestID'])) {
                            $record->update([
                                'checkout_request_id' => $response['CheckoutRequestID'],
                                'status' => 'pending',
                            ]);
                        } else {
                            $record->update(['status' => 'failed']);
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit'   => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
