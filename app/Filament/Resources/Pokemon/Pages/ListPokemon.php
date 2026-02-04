<?php

namespace App\Filament\Resources\Pokemon\Pages;

use App\Filament\Resources\Pokemon\PokemonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\Pokemon;

class ListPokemon extends ListRecords
{
    protected static string $resource = PokemonResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getViewData(): array
    {
        return [
            'pokemons' => Pokemon::orderBy('name')->get(),
        ];
    }

    protected string $view = 'filament.resources.pokemon-resource.pages.list-pokemons';
}
