<?php

namespace App\Filament\Resources\Profiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('middle_name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable(),
                TextColumn::make('time_of_birth')
                    ->time()
                    ->sortable(),
                TextColumn::make('place_of_birth')
                    ->searchable(),
                TextColumn::make('gender')
                    ->badge(),
                ImageColumn::make('image'),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable(),
                TextColumn::make('father')
                    ->searchable(),
                TextColumn::make('mother')
                    ->searchable(),
                TextColumn::make('maternal')
                    ->searchable(),
                TextColumn::make('rashi.name')
                    ->sortable(),
                TextColumn::make('nakshtra.name')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
