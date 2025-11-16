<?php

namespace App\Filament\Resources\Profiles\Pages;

use App\Filament\Resources\Profiles\ProfileResource;
use App\Filament\Resources\Profiles\Widgets\OppositeGenderProfilesWidget;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewProfile extends ViewRecord
{
    protected static string $resource = ProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->disabled(),
                TextInput::make('last_name')
                    ->disabled(),
            ]);
    }

    protected function getFooterWidgets(): array
    {
        return [
            OppositeGenderProfilesWidget::class,
        ];  
    }
}
