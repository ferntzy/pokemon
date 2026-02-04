<?php

namespace App\Filament\Resources\Countries;

use App\Filament\Resources\Countries\Pages\CreateCountry;
use App\Filament\Resources\Countries\Pages\EditCountry;
use App\Filament\Resources\Countries\Pages\ListCountries;
use App\Filament\Resources\Countries\Schemas\CountryForm;
use App\Filament\Resources\Countries\Tables\CountriesTable;
use App\Models\Country;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
Use Filament\Tables\Columns\ImageColumn;
Use Filament\Tables\Columns\TextColumn;
Use Filament\Tables\Columns\IconColumn;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAsiaAustralia;

    protected static ?string $recordTitleAttribute = 'Locations';

    public static function form(Schema $schema): Schema
    {
        return CountryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name_common')
            ->columns([
                ImageColumn::make('flag_png')
                    ->label('Flag')
                    ->size(48)               // adjust size as you like
                    ->circular()             // makes flag round (optional)
                    ->extraImgAttributes(['loading' => 'lazy']),

                TextColumn::make('name_common')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('cca3')
                    ->label('Code (ISO3)')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('capital')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('region')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subregion')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('population')
                    ->numeric(thousandsSeparator: ',')
                    ->sortable(),

                IconColumn::make('un_member')
                    ->label('UN Member')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                IconColumn::make('independent')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
    }
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCountries::route('/'),
            'create' => CreateCountry::route('/create'),
            'edit' => EditCountry::route('/{record}/edit'),
        ];
    }
}
