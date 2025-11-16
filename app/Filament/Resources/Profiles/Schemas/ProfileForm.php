<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('middle_name')
                    ->default(null),
                TextInput::make('last_name')
                    ->required(),
                DatePicker::make('date_of_birth'),
                TimePicker::make('time_of_birth'),
                TextInput::make('place_of_birth')
                    ->default(null),
                Select::make('gender')
                    ->options(['male' => 'Male', 'female' => 'Female'])
                    ->default(null),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('city')
                    ->default(null),
                TextInput::make('address')
                    ->default(null),
                TextInput::make('father')
                    ->default(null),
                TextInput::make('mother')
                    ->default(null),
                TextInput::make('father_occupation')
                    ->default(null),
                TextInput::make('mother_occupation')
                    ->default(null),
                TextInput::make('father_contact')
                    ->default(null),
                TextInput::make('mother_contact')
                    ->default(null),
                TextInput::make('maternal')
                    ->default(null),
                Select::make('rashi_id')
                    ->relationship('rashi', 'name')
                    ->default(null),
                Select::make('nakshtra_id')
                    ->relationship('nakshtra', 'name')
                    ->default(null),
                Select::make('nadi_id')
                    ->relationship('nadi', 'name')
                    ->default(null),
                Select::make('is_manglik')
                    ->options([1 => 'Yes', 0 => 'No'])
                    ->default(null),
                TextInput::make('height_feet')
                    ->numeric()
                    ->default(null),
                TextInput::make('height_inches')
                    ->numeric()
                    ->default(null),
                TextInput::make('weight')
                    ->numeric()
                    ->default(null),
                TextInput::make('education')
                    ->default(null),
                TextInput::make('occupation')
                    ->default(null),
                Select::make('status_id')
                    ->relationship('status', 'name')
                    ->default(null),
            ]);
    }
}
