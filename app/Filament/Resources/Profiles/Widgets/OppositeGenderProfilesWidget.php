<?php

namespace App\Filament\Resources\Profiles\Widgets;

use App\Models\Profile;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use PHPUnit\Metadata\Test;

class OppositeGenderProfilesWidget extends TableWidget
{
    public ?Profile $record = null;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Matching Profiles';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                ImageColumn::make('image')
                    ->circular()
                    ->size(60),
                TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->label('Date of Birth')
                    ->date()
                    ->sortable(),
                TextColumn::make('city')
                    ->label('City')
                    ->searchable(),
                TextColumn::make('gun')
                    ->label('Gun')
                    ->sortable(),
                TextColumn::make('nadi_dosha')
                    ->label('Nadi Dosha')
                    ->state(function (Profile $record) {
                        if ($record->nadi_id == null || $this->record->nadi_id == null) {
                            return 'Unknown';
                        }

                        return ($record->nadi_id == $this->record->nadi_id) ? 'Yes' : 'No';
                    })
                    ->badge()
                    ->color(function (Profile $record) {
                        if ($record->nadi_id == null || $this->record->nadi_id == null) {
                            return 'secondary';
                        }

                        return ($record->nadi_id == $this->record->nadi_id) ? 'danger' : 'success';
                    }),
                TextColumn::make('mangal_dosha')
                    ->label('Mangal Dosha')
                    ->state(function (Profile $record) {
                        if ($record->is_manglik === null || $this->record->is_manglik === null) {
                            return 'Unknown';
                        }

                        return ($record->is_manglik !== $this->record->is_manglik) ? 'Yes' : 'No';
                    })
                    ->badge()
                    ->color(function (Profile $record) {
                        if ($record->is_manglik === null || $this->record->is_manglik === null) {
                            return 'secondary';
                        }
                        return ($record->is_manglik !== $this->record->is_manglik) ? 'danger' : 'success';
                    }),

            ]);
    }

    protected function getTableQuery(): Builder
    {
        // Get the current profile from the page
        if (!$this->record) {
            $this->record = $this->getOwnerRecord();
        }

        if (!$this->record) {
            return Profile::query()->whereRaw('1 = 0'); // Return empty query
        }

        $oppositeGender = $this->record->gender === 'male' ? 'female' : 'male';

        $query = Profile::query()
            ->with(['rashi', 'nakshtra', 'nadi'])
            ->where('gender', $oppositeGender)
            ->where('profiles.id', '!=', $this->record->id);

        if ($this->record->gender === 'male') {
            // current = male → match female side in guns
            $query->join('guns', function ($join) {
                $join->on('profiles.rashi_id', '=', 'guns.female_rashi_id')
                    ->on('profiles.nakshtra_id', '=', 'guns.female_nakshtra_id')
                    ->where('guns.male_rashi_id', $this->record->rashi_id)
                    ->where('guns.male_nakshtra_id', $this->record->nakshtra_id);
            });
        } else {
            // current = female → match male side in guns
            $query->join('guns', function ($join) {
                $join->on('profiles.rashi_id', '=', 'guns.male_rashi_id')
                    ->on('profiles.nakshtra_id', '=', 'guns.male_nakshtra_id')
                    ->where('guns.female_rashi_id', $this->record->rashi_id)
                    ->where('guns.female_nakshtra_id', $this->record->nakshtra_id);
            });
        }

        return $query->select('profiles.*', 'guns.gun'); // include gun score
    }

    protected function getOwnerRecord(): ?Profile
    {
        return $this->getRecord();
    }
}
