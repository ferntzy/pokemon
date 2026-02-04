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

    // Pagination per-page
    public int $perPage = 36;

    // Server-side search (keeps search in query string)
    public string $search = '';
    protected array $queryString = ['search'];

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[On('show-pokemon')]
    public function showPokemon($pokemon)
    {
        $this->dispatch('show-pokemon-modal', pokemon: $pokemon);
    }

    public function getViewData(): array
    {
        $query = Pokemon::orderBy('id');

        if ($this->search) {
            $val = trim($this->search);
            $digits = preg_replace('/\D/', '', $val);

            $query->where(function ($q) use ($val, $digits) {
                $q->where('name', 'like', '%'.$val.'%');

                if ($digits !== '') {
                    $q->orWhere('id', (int) $digits);
                }
            });
        }

        return [
            'pokemons' => $query->paginate($this->perPage),
        ];
    }
    protected function getDefaultTableRecordsPerPage(): int
    {
        return 36;  // default: 36 per page
    }
    protected string $view = 'filament.resources.pokemon-resource.pages.list-pokemons';
}
