<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class EditProfile extends \Filament\Auth\Pages\EditProfile
{

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile Information'
                )->schema([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                TextInput::make(name: 'phone')
                ->phone()
                ->required(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
                ]),
            ]);
    }

}
