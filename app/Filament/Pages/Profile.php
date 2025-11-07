<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions;
use Illuminate\Support\Facades\Hash;

class Profile extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static string $view = 'filament.pages.profile';
    protected static ?string $title = 'My Profile';
    
    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill(auth()->user()->only([
            'name', 'email', 'profile_photo'
        ]));
    }
    
    public function form(Form $form): Form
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
                            ->alignCenter()
                            ->visibility('public'),
                        
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(User::class, ignoreRecord: true),
                    ])->columns(2),
                
                Forms\Components\Section::make('Update Password')
                    ->schema([
                        Forms\Components\TextInput::make('current_password')
                            ->password()
                            ->required()
                            ->currentPassword()
                            ->label('Current Password'),
                            
                        Forms\Components\TextInput::make('new_password')
                            ->password()
                            ->required()
                            ->minLength(8)
                            ->label('New Password'),
                            
                        Forms\Components\TextInput::make('new_password_confirmation')
                            ->password()
                            ->required()
                            ->same('new_password')
                            ->label('Confirm Password'),
                    ])->columns(1),
            ])
            ->statePath('data');
    }
    
    public function save(): void
    {
        $data = $this->form->getState();
        
        $user = auth()->user();
        
        // Update profile info
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'profile_photo' => $data['profile_photo'] ?? $user->profile_photo,
        ]);
        
        // Update password if provided
        if (!empty($data['new_password'])) {
            $user->update([
                'password' => Hash::make($data['new_password']),
            ]);
        }
        
        $this->redirect('/admin');
    }
    
    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Save Changes')
                ->action('save'),
        ];
    }
}