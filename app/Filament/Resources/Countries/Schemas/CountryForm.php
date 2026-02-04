<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('cca3')
                    ->required(),
                TextInput::make('cca2'),
                TextInput::make('name_common')
                    ->required(),
                TextInput::make('name_official'),
                TextInput::make('capital'),
                TextInput::make('region'),
                TextInput::make('subregion'),
                TextInput::make('population')
                    ->numeric(),
                TextInput::make('area')
                    ->numeric(),
                TextInput::make('flag_png'),
                TextInput::make('flag_svg'),
                Toggle::make('independent'),
                Toggle::make('un_member'),
                TextInput::make('currencies'),
                TextInput::make('languages'),
                TextInput::make('timezones'),
            ]);
    }
}
