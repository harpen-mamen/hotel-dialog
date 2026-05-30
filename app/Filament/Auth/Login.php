<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    protected Width | string | null $maxContentWidth = Width::ExtraSmall;

    protected array $extraBodyAttributes = [
        'class' => 'hotel-login-screen',
    ];

    public function hasLogo(): bool
    {
        return true;
    }

    public function getHeading(): string | Htmlable | null
    {
        return null;
    }

    public function getSubheading(): string | Htmlable | null
    {
        return null;
    }

    public function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
            ]);
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email')
            ->hiddenLabel()
            ->placeholder('Email')
            ->prefixIcon('heroicon-m-envelope')
            ->prefixIconColor('gray')
            ->email()
            ->required()
            ->autocomplete()
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Password')
            ->hiddenLabel()
            ->placeholder('Password')
            ->prefixIcon('heroicon-m-lock-closed')
            ->prefixIconColor('gray')
            ->password()
            ->revealable(false)
            ->autocomplete('current-password')
            ->required();
    }
}
