<?php

namespace App\Filament\Resources\Pokemon\Pages;

use App\Filament\Resources\Pokemon\PokemonResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPokemon extends ViewRecord
{
    protected static string $resource = PokemonResource::class;

    // Use a custom Blade view for the record page
    protected string $view = 'filament.resources.pokemon-resource.pages.view-pokemon';

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         EditAction::make(),
    //     ];
    // }
}
