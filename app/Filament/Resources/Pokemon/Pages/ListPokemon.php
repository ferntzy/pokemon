<?php

namespace App\Filament\Resources\Pokemon\Pages;

use App\Filament\Resources\Pokemon\PokemonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\Pokemon;
use Livewire\Attributes\On;
class ListPokemon extends ListRecords
{
    protected static string $resource = PokemonResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    #[On('show-pokemon')]
    public function showPokemon($pokemon)
    {
        $this->dispatch('show-pokemon-modal', pokemon: $pokemon);
    }

    public function getViewData(): array
    {
        return [
            'pokemons' => Pokemon::orderBy('name')->get(),
        ];
    }

    protected string $view = 'filament.resources.pokemon-resource.pages.list-pokemons';
}
