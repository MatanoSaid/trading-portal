<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
        return match (true) {
            $count === 0 => 'danger',     // red
            $count < 10  => 'warning',    // yellow
            $count < 100 => 'info',       // blue
            default      => 'success',    // green
        };
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Profile Information')
                    ->schema([
                        Forms\Components\FileUpload::make('profile_photo')
                            ->label('Profile Photo')
                            ->image()
                            ->avatar()
                            ->directory('profile-photos')
                            ->columnSpanFull()
                            ->disk('public')
                            ->visibility('public')
                            ->alignCenter()
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('300')
                            ->imageResizeTargetHeight('300')
                            ->maxSize(2048),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\Select::make('role')
                            ->options([
                                'individual' => 'Individual',
                                'institutional' => 'Institutional',
                                'broker' => 'Broker',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('balance')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->prefix('$'),
                    ])->columns(2),

                Forms\Components\Section::make('Security')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->confirmed(),

                        Forms\Components\TextInput::make('password_confirmation')
                            ->password()
                            ->label('Confirm Password')
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->dehydrated(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\ImageColumn::make('avatar_url') // <-- Use accessor
                        ->label('')
                        ->circular()
                        ->size(80)
                        ->grow(false),

                    Tables\Columns\TextColumn::make('name')
                        ->searchable()
                        ->sortable()
                        ->weight('bold')
                        ->size('lg')
                        ->alignCenter(),

                    Tables\Columns\TextColumn::make('email')
                        ->searchable()
                        ->sortable()
                        ->color('gray')
                        ->size('sm')
                        ->alignCenter()
                        ->limit(25),

                    Tables\Columns\TextColumn::make('role')
                        ->badge()
                        ->colors([
                            'individual' => 'primary',
                            'institutional' => 'success',
                            'broker' => 'warning',
                        ])
                        ->formatStateUsing(fn ($state) => ucfirst($state))
                        ->alignCenter(),

                    Tables\Columns\TextColumn::make('balance')
                        ->money('USD')
                        ->alignCenter()
                        ->sortable(),

                    Tables\Columns\TextColumn::make('created_at')
                        ->dateTime('M d, Y')
                        ->sortable()
                        ->alignCenter()
                        ->color('gray')
                        ->size('xs'),
                ])->space(3),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
                '2xl' => 4,
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'individual' => 'Individual',
                        'institutional' => 'Institutional',
                        'broker' => 'Broker',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil')
                    ->size('sm')
                    ->button(),

                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-o-eye')
                    ->size('sm')
                    ->button(),

                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->size('sm')
                    ->button(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name')
            ->recordClasses(function ($record) {
                $heights = ['min-h-[180px]', 'min-h-[200px]', 'min-h-[220px]', 'min-h-[240px]'];
                $randomHeight = $heights[array_rand($heights)];

                return "bg-white rounded-xl shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 {$randomHeight}";
            });
    }

    public static function getRelations(): array
    {
        return [
            // Add relation managers if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
            'view' => Pages\ViewUser::route('/{record}'),
        ];
    }
}
